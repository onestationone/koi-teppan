<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTotalPaymentOrder extends Migration
{
    public function up()
    {
        $fields = [
            'total_payment' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0.00,
            ],
        ];

        $this->forge->addColumn('orders', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('orders', 'total_payment');
    }
}
