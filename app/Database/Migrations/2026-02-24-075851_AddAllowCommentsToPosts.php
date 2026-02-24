<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAllowCommentsToPosts extends Migration
{
    public function up()
    {
        $this->forge->addColumn('posts', [
            'allow_comments' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'after'      => 'image_path'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('posts', 'allow_comments');
    }
}
