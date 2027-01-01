<?php

return [
	
	'model' => '\Neonbug\News\Models\News', 

	/*
	|--------------------------------------------------------------------------
	| Versions
	|--------------------------------------------------------------------------
	|
	| Set this to TRUE, if you want to keep all versions of each item. Editors
	| can then save drafts and choose which version is live.
	|
	*/

	'versioning' => false,

	/*
	|--------------------------------------------------------------------------
	| Year and month in urls
	|--------------------------------------------------------------------------
	|
	| Set this to TRUE, if you want urls of news to contain year and month from
	| published_from_date (e.g. /en/news/2027/1/abc instead of /en/news/abc).
	|
	| Slugs then only have to be unique within a month, so there are no routes
	| named by slug (e.g. news::slug::abc). Use item's id instead
	| (e.g. news::slug::item-5).
	|
	*/

	'slug_year_month' => false,
	
	'list' => [
		'fields' => [
			'id_news' => [
				'type' => 'text'
			], 
			'title' => [
				'type' => 'text'
			], 
			'slug' => [
				'type' => 'text', 
				'important' => false
			], 
			'published' => [
				'type' => 'boolean', 
				'important' => false
			], 
			'published_from_date' => [
				'type' => 'date', 
				'important' => false
			], 
			'updated_at' => [
				'type' => 'date', 
				'important' => false
			]
		]
	], 
	
	'add' => [
		'language_dependent_fields' => [
			[
				'name' => 'title', 
				'type' => 'single_line_text', 
				'value' => ''
			], 
			[
				'name' => 'slug', 
				'type' => 'slug', 
				'value' => '', 
				'generate_from' => 'title'
			], 
			[
				'name' => 'excerpt', 
				'type' => 'rich_text', 
				'value' => ''
			], 
			[
				'name' => 'contents', 
				'type' => 'rich_text', 
				'value' => ''
			]
		], 
		'language_independent_fields' => [
			[
				'name' => 'published_from_date', 
				'type' => 'date', 
				'value' => date('Y-m-d')
			], 
			[
				'name' => 'main_image', 
				'type' => 'image', 
				'value' => ''
			], 
			[
				'name' => 'published', 
				'type' => 'boolean', 
				'value' => true
			]
		]
	], 
	
	'edit' => [
		'language_dependent_fields' => [
			[
				'name' => 'title', 
				'type' => 'single_line_text', 
				'value' => ''
			], 
			[
				'name' => 'slug', 
				'type' => 'slug', 
				'value' => '', 
				'generate_from' => 'title'
			], 
			[
				'name' => 'excerpt', 
				'type' => 'rich_text', 
				'value' => ''
			], 
			[
				'name' => 'contents', 
				'type' => 'rich_text', 
				'value' => ''
			]
		], 
		'language_independent_fields' => [
			[
				'name' => 'published_from_date', 
				'type' => 'date', 
				'value' => date('Y-m-d')
			], 
			[
				'name' => 'main_image', 
				'type' => 'image', 
				'value' => ''
			], 
			[
				'name' => 'published', 
				'type' => 'boolean', 
				'value' => true
			]
		]
	]
	
];
