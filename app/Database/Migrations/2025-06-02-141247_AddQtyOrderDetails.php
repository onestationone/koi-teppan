<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddQtyOrderDetails extends Migration
{
    public function up()
    {
        $fields = [
            'qty' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 1,
                'null'       => false,
            ],
        ];

        $this->forge->addColumn('order_details', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('order_details', 'qty');
    }
}
