<?php namespace Neonbug\News\Controllers;

use Request;
use Auth;
use Neonbug\Common\Models\Resource;

class AdminController extends \Neonbug\Common\Http\Controllers\BaseAdminController {
	
	const CONFIG_PREFIX = 'neonbug.news';
	private $model;
	
	public function __construct()
	{
		parent::__construct();
		
		$this->model = config(static::CONFIG_PREFIX . '.model');
	}
	
	protected function getModel()        { return $this->model; }
	protected function getRepository()   { return '\Neonbug\News\Repositories\NewsRepository'; }
	protected function getConfigPrefix() { return self::CONFIG_PREFIX; }
	protected function getRoutePrefix()  { return 'news'; }
	protected function getPackageName()  { return 'news'; }
	protected function getListTitle()    { return [ 
		trans($this->getPackageName() . '::admin.title.main'), 
		trans($this->getPackageName() . '::admin.title.list')
	]; }
	protected function getAddTitle()     { return [ 
		trans($this->getPackageName() . '::admin.title.main'), 
		trans($this->getPackageName() . '::admin.title.add')
	]; }
	protected function getEditTitle()    { return [ 
		trans($this->getPackageName() . '::admin.title.main'), 
		trans($this->getPackageName() . '::admin.title.edit')
	]; }
	
	// with year and month in urls, slugs only have to be unique within a month
	protected function slugExists($id_language, $slug, $id_item, $field_name)
	{
		$date = $this->getSlugDates()['published_from_date'] ?? null;
		$timestamp = (is_string($date) ? strtotime($date) : false);

		if (config($this->getConfigPrefix() . '.slug_year_month', false) !== true || $timestamp === false)
		{
			return parent::slugExists($id_language, $slug, $id_item, $field_name);
		}

		$ids = Resource::where('table_name', $this->getRoutePrefix())
			->where('id_language', $id_language)
			->where('column_name', $field_name)
			->where('value', $slug)
			->where('id_row', '!=', $id_item)
			->pluck('id_row');

		$model = $this->getModel();
		return $model::whereIn('id_news', $ids)
			->whereYear('published_from_date', date('Y', $timestamp))
			->whereMonth('published_from_date', date('n', $timestamp))
			->exists();
	}

	public function adminAddPost()
	{
		$is_preview = (Request::input('preview') !== null);
		
		$model = $this->getModel();
		$item = new $model();
		$item->id_user = Auth::user()->id_user;
		
		return $this->adminAddPostHandle(
			$is_preview, 
			$item, 
			Request::input('field'), //first level keys are language ids, second level are field names
			(Request::file('field') == null ? [] : Request::file('field')), //first level keys are language ids, second level are field names
			Auth::user()->id_user, 
			config($this->getConfigPrefix() . '.add.language_independent_fields'), 
			config($this->getConfigPrefix() . '.add.language_dependent_fields'), 
			$this->getRoutePrefix()
		);
	}
	
}
