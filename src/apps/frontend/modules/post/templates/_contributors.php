<h1>Les <?php echo count($contributors) ?> mélomanes fêlé⋅e⋅s</h1>

	<ul>
<?php $i = 0; ?>
<?php foreach ($contributors as $contributor): ?>
    <li>
    	<?php echo link_to($contributor->getDisplayName(), '@homepage?c='.$contributor->username, array('title' => 'Écouter la playlist de ' . $contributor->getDisplayName())) ?>
    </li>
<?php $i++; ?>
<?php if ($i % max(1, round(count($contributors) / 4)) == 0): ?>
	</ul>
	<ul>
<?php endif; ?>
<?php endforeach; ?>
	</ul>