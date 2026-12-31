<?php

/**
 * Mesure la couverture des tests unitaires, en lignes, sur le code écrit à la main.
 *
 *   php test/bin/couverture.php [--minimum=90] [--details] [--resume=fichier.md]
 *
 * ADR-0007 fixe la cible et ses bornes : tests unitaires seulement, ni tests, ni
 * fichiers générés, ni gabarits. `measured_files()` traduit ces bornes en chemins.
 *
 * L'extension PCOV relève les lignes exécutées. Elle est dans l'image Docker du projet et
 * dans la CI, jamais en production.
 *
 * Chaque script de test tourne dans son propre processus, comme avec `test:unit` : les
 * tests déclarent des fonctions globales et partagent la base de test.
 */

if (!extension_loaded('pcov'))
{
  fwrite(STDERR, "L'extension PCOV manque. L'image Docker du projet la porte : mise run couverture.\n");
  exit(2);
}

$root = dirname(dirname(__DIR__));

// --- Processus fils ----------------------------------------------------------

if (isset($argv[1]) && '--collect' === $argv[1])
{
  collect_executed_lines($root, $argv[2], $argv[3]);

  return;
}

if (isset($argv[1]) && '--executable' === $argv[1])
{
  collect_executable_lines($argv[2], $argv[3]);

  return;
}

// --- Processus principal -----------------------------------------------------

$options = getopt('', array('minimum:', 'details', 'resume:'));

// getopt() tait une valeur vide : sans ce refus, un minimum mal lu laisserait tout passer.
if (preg_grep('/^--minimum/', $argv) && (!isset($options['minimum']) || !is_numeric($options['minimum'])))
{
  fwrite(STDERR, "« --minimum » attend un nombre.\n");
  exit(2);
}

$files = measured_files($root);

$executed = array();
$failures = array();

foreach (test_scripts($root) as $script)
{
  $lines = run_child('--collect', $script, $status);

  if (null === $lines || 0 !== $status)
  {
    $failures[] = substr($script, strlen($root) + 1);
  }

  foreach ((array) $lines as $file => $numbers)
  {
    $executed[$file] = (isset($executed[$file]) ? $executed[$file] : array()) + array_flip($numbers);
  }
}

if ($failures)
{
  fwrite(STDERR, "Mesure impossible, ces tests échouent :\n  ".implode("\n  ", $failures)."\n");
  exit(1);
}

$rows = array();
$totalLines = 0;
$totalCovered = 0;

foreach ($files as $file)
{
  $expected = run_child('--executable', $file);

  if (null === $expected)
  {
    fwrite(STDERR, sprintf("Mesure impossible : %s n'a pas pu être chargé.\n", $file));
    exit(1);
  }

  $missing = array();

  foreach ($expected as $number)
  {
    if (!isset($executed[$file][$number]))
    {
      $missing[] = $number;
    }
  }

  $covered = count($expected) - count($missing);
  $totalLines += count($expected);
  $totalCovered += $covered;

  if ($expected)
  {
    $rows[] = array(substr($file, strlen($root) + 1), $covered, count($expected), $missing);
  }
}

// Arrondi vers le bas : 89,96 % ne doit pas s'afficher « 90,0 % ».
$rate = floor(1000 * $totalCovered / $totalLines) / 10;
$verdict = sprintf('Couverture des tests unitaires : %s %% (%d lignes sur %d)', format_rate($rate), $totalCovered, $totalLines);

foreach ($rows as $row)
{
  printf("%6s %%  %4d/%-4d  %s\n", format_rate(floor(1000 * $row[1] / $row[2]) / 10), $row[1], $row[2], $row[0]);

  if (isset($options['details']) && $row[3])
  {
    printf("             lignes jamais exécutées : %s\n", format_ranges($row[3]));
  }
}

echo "\n".$verdict."\n";

if (isset($options['resume']))
{
  file_put_contents($options['resume'], markdown_summary($verdict, $rows), FILE_APPEND);
}

// Annotation GitHub Actions : le taux se lit alors sur la pull request.
if (getenv('GITHUB_ACTIONS'))
{
  printf("::notice title=Couverture::%s\n", $verdict);
}

if (isset($options['minimum']) && $rate < (float) $options['minimum'])
{
  fwrite(STDERR, sprintf("La couverture passe sous le minimum de %s %%.\n", $options['minimum']));
  exit(1);
}

exit(0);

// --- Fonctions ---------------------------------------------------------------

/**
 * Le code écrit à la main que la cible concerne.
 *
 * Écartés parce qu'ils sont générés par symfony ou Doctrine :
 *   - lib/model|form|filter/doctrine/…/base ;
 *   - lib/migration ;
 *   - les contrôleurs frontaux de web/.
 *
 * Écartés parce qu'ils viennent d'ailleurs : lib/vendor et tous les greffons, sauf
 * sfDesastrePlugin, qui est propre au site.
 */
function measured_files($root)
{
  $directories = array('apps', 'config', 'lib', 'plugins/sfDesastrePlugin');
  $excluded = '#/(templates|base|vendor|migration|test)/#';
  $files = array($root.'/web/router.php');

  foreach ($directories as $directory)
  {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/'.$directory, FilesystemIterator::SKIP_DOTS));

    foreach ($iterator as $file)
    {
      $path = $file->getPathname();

      if ('.php' === substr($path, -4) && !preg_match($excluded, substr($path, strlen($root))))
      {
        $files[] = $path;
      }
    }
  }

  sort($files);

  return $files;
}

function test_scripts($root)
{
  $scripts = array();
  $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/test/unit', FilesystemIterator::SKIP_DOTS));

  foreach ($iterator as $file)
  {
    if ('Test.php' === substr($file->getFilename(), -8))
    {
      $scripts[] = $file->getPathname();
    }
  }

  sort($scripts);

  return $scripts;
}

function run_child($mode, $argument, &$status = null)
{
  $result = tempnam(sys_get_temp_dir(), 'couverture');
  $command = array(
    PHP_BINARY,
    '-d', 'pcov.enabled=1',
    '-d', 'pcov.directory='.dirname(dirname(__DIR__)),
    '-d', 'pcov.exclude=#/src/(vendor|cache)/#',
    __FILE__, $mode, $argument, $result,
  );

  exec(implode(' ', array_map('escapeshellarg', $command)).' 2>&1', $output, $status);

  $lines = json_decode(file_get_contents($result), true);
  unlink($result);

  if (null === $lines || 0 !== $status)
  {
    fwrite(STDERR, implode("\n", array_slice($output, -20))."\n");
  }

  return $lines;
}

/** Exécute un script de test et note les lignes qu'il traverse. */
function collect_executed_lines($root, $script, $result)
{
  register_shutdown_function(function () use ($root, $result) {
    pcov\stop();
    $lines = array();

    foreach (pcov\collect(pcov\all) as $file => $numbers)
    {
      // PCOV rend toutes les lignes exécutables ; -1 marque celles qui n'ont pas servi.
      $lines[$file] = array_keys(array_filter($numbers, function ($count) {
        return $count > 0;
      }));
    }

    file_put_contents($result, json_encode($lines));

    // Lime rend 0 même quand une assertion échoue : le relevé d'un tel test ne vaut rien.
    foreach (lime_test::to_array() as $report)
    {
      if ($report['stats']['failed'])
      {
        exit(1);
      }
    }
  });

  pcov\start();

  // Portée globale : les scripts de test y déclarent $t et leurs variables.
  (function () use ($script) {
    include $script;
  })();
}

/**
 * Relève les lignes exécutables d'un fichier, qu'un test le charge ou non.
 *
 * Le fichier est chargé seul, hors de symfony : une classe parente absente est
 * remplacée par une classe vide, car seules comptent les lignes du fichier lui-même.
 * Un processus par fichier, parce que les deux applications déclarent chacune une
 * classe `postActions`.
 */
function collect_executable_lines($file, $result)
{
  spl_autoload_register(function ($class) {
    if (preg_match('/^\w+$/', $class))
    {
      eval(sprintf('class %s {}', $class));
    }
  });

  pcov\start();
  include $file;
  pcov\stop();

  $lines = pcov\collect(pcov\inclusive, array($file));
  file_put_contents($result, json_encode(isset($lines[$file]) ? array_keys($lines[$file]) : array()));
}

function format_rate($rate)
{
  return number_format($rate, 1, ',', '');
}

function format_ranges(array $numbers)
{
  $ranges = array();
  $start = $previous = array_shift($numbers);

  foreach (array_merge($numbers, array(null)) as $number)
  {
    if (null !== $number && $number === $previous + 1)
    {
      $previous = $number;

      continue;
    }

    $ranges[] = $start === $previous ? $start : $start.'-'.$previous;
    $start = $previous = $number;
  }

  return implode(', ', $ranges);
}

function markdown_summary($verdict, array $rows)
{
  usort($rows, function ($a, $b) {
    return ($b[2] - $b[1]) - ($a[2] - $a[1]);
  });

  $markdown = "## ".$verdict."\n\n| Fichier | Lignes couvertes |\n| --- | ---: |\n";

  foreach ($rows as $row)
  {
    $markdown .= sprintf("| `%s` | %d sur %d |\n", $row[0], $row[1], $row[2]);
  }

  return $markdown."\n";
}
