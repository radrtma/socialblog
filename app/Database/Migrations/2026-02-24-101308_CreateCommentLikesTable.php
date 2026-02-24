<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCommentLikesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'clike_id' => [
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
        ]);
        $this->forge->addKey('clike_id', true);
        $this->forge->addUniqueKey(['comment_id', 'member_id']);
        $this->forge->addForeignKey('comment_id', 'comments', 'comment_id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('member_id', 'members', 'member_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('comment_likes');
    }

    public function down()
    {
        $this->forge->dropTable('comment_likes');
    }
}
