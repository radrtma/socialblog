<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRepliesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'ctc_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => false,
                'auto_increment' => true,
            ],
            'comment_id' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'member_id' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'reply_text' => [
                'type' => 'TEXT',
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);
        $this->forge->addKey('ctc_id', true);
        $this->forge->addForeignKey('comment_id', 'comments', 'comment_id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('member_id', 'members', 'member_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ctc');
    }

    public function down()
    {
        $this->forge->dropTable('ctc');
    }
}
