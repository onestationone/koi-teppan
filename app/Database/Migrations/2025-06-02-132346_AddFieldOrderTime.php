<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\I18n\Time as Date;

class AddFieldOrderTime extends Migration
{
    public function up()
    {
        $fields = [
            'order_time' => [
                'type' => 'Time',
                'null' => true,
                'default' => Date::now(),
                'after' => 'order_date'
            ]
        ];

        $this->forge->addColumn('orders', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('orders', 'order_time');
    }
}
