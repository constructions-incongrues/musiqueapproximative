<?php
class postComponents extends sfComponents
{
  public function executeContributors(sfWebRequest $request)
  {
    $contributors = array();

    // TODO : this is crappy performance-wise
    $contributors = Doctrine_Core::getTable('sfGuardUser')
    	->createQuery('u')
    	->innerJoin('u.UserProfile up')
    	->where('u.is_active = 1')
    	// Sans morceau visible, le lien vers la playlist mènerait à une page 404.
    	->andWhere('u.id IN (SELECT p.contributor_id FROM Post p WHERE '.PostTable::WHERE_ONLINE.')')
    	// Le nom affiché, et non `display_name` : vide, il laisse place à l'identifiant.
    	->orderBy("IF(up.display_name <> '', up.display_name, u.username)")
    	->execute();

    // Pass data to view
    $this->contributors = $contributors;
  }
}
