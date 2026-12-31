<?php

/**
 * Contrôle des paramètres reçus par une adresse publique (ADR-0005, validation).
 *
 * Chaque module déclare ses paramètres dans sa classe d'actions, avec un validateur
 * Symfony par nom. Le contrôle a lieu avant l'action et réécrit la requête : l'action,
 * les gabarits et les désastres ne lisent donc que des valeurs contrôlées.
 *
 * Une valeur refusée est retirée de la requête, comme si elle n'avait pas été fournie.
 * C'est la règle que `src/web/openapi.yaml` énonce déjà pour `format`.
 */
class maRequestParameters
{
  /**
   * Contrôle les paramètres déclarés et réécrit la requête.
   *
   * @param  sfContext $context
   * @param  array     $validators nom du paramètre => sfValidatorBase
   * @return array     Les noms des paramètres refusés
   */
  public static function clean(sfContext $context, array $validators)
  {
    $holder = $context->getRequest()->getParameterHolder();
    $rejected = array();

    foreach ($validators as $name => $validator)
    {
      if (!$holder->has($name))
      {
        continue;
      }

      try
      {
        $value = $holder->get($name);

        // `?c[]=x` arrive en tableau, que les validateurs convertiraient en « Array ».
        if (!is_scalar($value) && null !== $value)
        {
          throw new sfValidatorError($validator, 'invalid');
        }

        $value = $validator->clean($value);
      }
      catch (sfValidatorError $error)
      {
        $rejected[] = $name;
        $value = null;
      }

      if (null === $value)
      {
        $holder->remove($name);
      }
      else
      {
        $holder->set($name, $value);
      }
    }

    // La clé du cache de page vient de l'adresse brute, valeur refusée comprise. Un octet
    // nul y ferait échouer l'écriture du fichier : une telle page n'est pas conservée.
    if ($rejected && $cache = $context->getViewCacheManager())
    {
      $cache->addCache($context->getModuleName(), $context->getActionName(), array('lifeTime' => 0));
    }

    return $rejected;
  }

  /**
   * Texte libre : tout texte UTF-8 sans octet nul. Une chaîne vide reste une chaîne vide.
   */
  public static function text()
  {
    // Avec le modificateur `u`, preg_match() échoue sur un texte qui n'est pas en UTF-8.
    return self::pattern('/\A[^\x00]*+\z/u');
  }

  public static function pattern($pattern)
  {
    return new sfValidatorRegex(self::options(array('pattern' => $pattern, 'empty_value' => '')));
  }

  public static function integer(array $options = array())
  {
    return new sfValidatorInteger(self::options($options));
  }

  public static function choice(array $choices)
  {
    return new sfValidatorChoice(self::options(array('choices' => $choices)));
  }

  private static function options(array $options)
  {
    // Sans `trim`, actif par défaut : il retirerait aussi un octet nul placé au bord, et
    // la valeur passerait pour saine.
    return $options + array('required' => false, 'trim' => false);
  }
}
