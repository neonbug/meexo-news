<?php

use Illuminate\Database\Migrations\Migration;

class AddNewsVersions extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		App::make('\Neonbug\Common\Helpers\MigrationHelper')->addVersionColumns('news');
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		App::make('\Neonbug\Common\Helpers\MigrationHelper')->removeVersionColumns('news', 'id_news');
	}

}
