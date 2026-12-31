<?php

/**
 * Confronte une donnee a un schema JSON (draft-07).
 *
 * Ne couvre que les mots-cles employes par les schemas du depot, et leve une exception
 * sur tout autre. Un mot-cle ignore en silence rendrait le controle vert sans rien
 * verifier : mieux vaut un test rouge, qui demande d'ajouter le mot-cle ici.
 *
 * Aucune dependance : le depot n'en ajoute pas quand quelques lignes suffisent
 * (ADR-0020, ajout de dependances).
 */
class JsonSchemaChecker
{
  /** Mots-cles qui decrivent sans contraindre. */
  private static $annotations = array(
    '$schema', '$id', 'title', 'description', 'examples', 'default', 'deprecated', 'definitions',
  );

  private $root;

  public function __construct(array $schema)
  {
    $this->root = $schema;
  }

  /**
   * @return string[] une ligne par ecart, prefixee du chemin fautif ; vide si conforme
   */
  public function check($data)
  {
    return $this->visit($data, $this->root, '');
  }

  private function visit($data, array $schema, $path)
  {
    // En draft-07, les mots-cles voisins de `$ref` sont ignores.
    if (isset($schema['$ref']))
    {
      return $this->visit($data, $this->resolve($schema['$ref']), $path);
    }

    $errors = array();
    foreach ($schema as $keyword => $expected)
    {
      if (in_array($keyword, self::$annotations, true))
      {
        continue;
      }

      foreach ($this->apply($keyword, $expected, $data, $schema, $path) as $error)
      {
        $errors[] = $error;
      }
    }

    return $errors;
  }

  private function apply($keyword, $expected, $data, array $schema, $path)
  {
    $here = '' === $path ? '(racine)' : $path;
    $isNumber = is_int($data) || is_float($data);

    switch ($keyword)
    {
      case 'type':
        return self::hasType($data, $expected) ? array() : array(sprintf('%s : type %s attendu, %s lu', $here, $expected, self::show($data)));

      case 'enum':
        return in_array($data, $expected, true) ? array() : array(sprintf('%s : %s hors de la liste %s', $here, self::show($data), self::show($expected)));

      case 'minimum':
        return !$isNumber || $data >= $expected ? array() : array(sprintf('%s : %s sous le minimum %s', $here, $data, $expected));

      case 'maximum':
        return !$isNumber || $data <= $expected ? array() : array(sprintf('%s : %s au-dessus du maximum %s', $here, $data, $expected));

      case 'pattern':
        return !is_string($data) || 1 === preg_match('~'.str_replace('~', '\~', $expected).'~u', $data)
          ? array() : array(sprintf('%s : « %s » ne suit pas le motif %s', $here, $data, $expected));

      case 'format':
        if ('uri' !== $expected)
        {
          throw new InvalidArgumentException(sprintf('format de schema non pris en charge : %s', $expected));
        }

        return !is_string($data) || false !== filter_var($data, FILTER_VALIDATE_URL)
          ? array() : array(sprintf('%s : « %s » n\'est pas une URL absolue', $here, $data));

      case 'minItems':
        return !self::hasType($data, 'array') || count($data) >= $expected ? array() : array(sprintf('%s : au moins %d element(s) attendu(s)', $here, $expected));

      case 'maxItems':
        return !self::hasType($data, 'array') || count($data) <= $expected ? array() : array(sprintf('%s : au plus %d element(s) attendu(s)', $here, $expected));

      case 'items':
        $errors = array();
        foreach (self::hasType($data, 'array') ? $data : array() as $index => $item)
        {
          $errors = array_merge($errors, $this->visit($item, $expected, $path.'['.$index.']'));
        }

        return $errors;

      case 'required':
        $errors = array();
        foreach (self::hasType($data, 'object') ? $expected : array() as $name)
        {
          if (!array_key_exists($name, $data))
          {
            $errors[] = sprintf('%s : cle « %s » manquante', $here, $name);
          }
        }

        return $errors;

      case 'properties':
        $errors = array();
        foreach (self::hasType($data, 'object') ? $expected : array() as $name => $child)
        {
          if (array_key_exists($name, $data))
          {
            $errors = array_merge($errors, $this->visit($data[$name], $child, ltrim($path.'.'.$name, '.')));
          }
        }

        return $errors;

      case 'additionalProperties':
        $known = isset($schema['properties']) ? $schema['properties'] : array();
        $errors = array();
        foreach (self::hasType($data, 'object') ? array_diff_key($data, $known) : array() as $name => $value)
        {
          if (false === $expected)
          {
            $errors[] = sprintf('%s : cle « %s » inconnue', $here, $name);
          }
          elseif (is_array($expected))
          {
            $errors = array_merge($errors, $this->visit($value, $expected, ltrim($path.'.'.$name, '.')));
          }
        }

        return $errors;

      case 'anyOf':
      case 'oneOf':
        $matches = 0;
        foreach ($expected as $branch)
        {
          $matches += array() === $this->visit($data, $branch, $path) ? 1 : 0;
        }

        return 1 === $matches || ('anyOf' === $keyword && $matches > 1)
          ? array() : array(sprintf('%s : %s satisfait %d forme(s) de %s', $here, self::show($data), $matches, $keyword));
    }

    throw new InvalidArgumentException(sprintf('mot-cle de schema non pris en charge : %s', $keyword));
  }

  /** Apostrophes et non guillemets : Lime retire les seconds de ce qu'il affiche. */
  private static function show($value)
  {
    return str_replace('"', "'", json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
  }

  /**
   * PHP ne distingue pas une liste vide d'un objet vide : `array()` satisfait les deux.
   */
  private static function hasType($data, $type)
  {
    $isList = is_array($data) && array_keys($data) === array_keys(array_keys($data));

    switch ($type)
    {
      case 'object':
        return is_array($data) && (!$isList || array() === $data);
      case 'array':
        return $isList;
      case 'string':
        return is_string($data);
      case 'boolean':
        return is_bool($data);
      case 'integer':
        return is_int($data) || (is_float($data) && floor($data) === $data);
      case 'number':
        return is_int($data) || is_float($data);
    }

    throw new InvalidArgumentException(sprintf('type de schema non pris en charge : %s', json_encode($type)));
  }

  private function resolve($reference)
  {
    if (0 !== strpos($reference, '#/'))
    {
      throw new InvalidArgumentException(sprintf('reference de schema non prise en charge : %s', $reference));
    }

    $target = $this->root;
    foreach (explode('/', substr($reference, 2)) as $segment)
    {
      if (!isset($target[$segment]))
      {
        throw new InvalidArgumentException(sprintf('reference de schema introuvable : %s', $reference));
      }
      $target = $target[$segment];
    }

    return $target;
  }
}
