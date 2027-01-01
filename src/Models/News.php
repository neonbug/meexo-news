<?php namespace Neonbug\News\Models;

class News extends \Neonbug\Common\Models\BaseModel implements \Neonbug\Common\Traits\VersionTraitInterface {
	
	use \Neonbug\Common\Traits\VersionTrait;
	
	protected $casts = [
		'published' => 'boolean',
	];
	
}
