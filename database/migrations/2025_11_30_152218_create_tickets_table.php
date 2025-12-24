<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            $table->string('ticket_number')->unique();

            // Relasi ke kategori
            $table->foreignId('ticket_category_id')
                ->constrained('ticket_categories');

            $table->string('category_code', 10); // cache kode kategori (INC, REQ, dll)

            // Info utama ticket
            $table->string('title');
            $table->string('short_description')->nullable();
            $table->text('description')->nullable();

            $table->enum('priority', ['low', 'medium', 'high', 'critical'])
                ->default('medium');

            $table->enum('status', ['open', 'in_progress', 'pending', 'done', 'closed'])
                ->default('open');

            // Relasi ke user
            $table->foreignId('requester_id')
                ->constrained('users'); // pembuat ticket

            $table->foreignId('assignee_id')
                ->nullable()
                ->constrained('users'); // engineer yang menangani

            $table->string('assignment_group')->nullable();

            // Waktu penting
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('done_at')->nullable();
            $table->timestamp('closed_at')->nullable();

            // SLA Assign (Open -> In Progress)
            $table->unsignedInteger('assign_sla_minutes')->nullable();
            $table->timestamp('assign_sla_due_at')->nullable();
            $table->enum('assign_sla_status', ['on_time', 'warning', 'breach', 'met'])
                ->default('on_time');

            // SLA Work (In Progress -> Done)
            $table->unsignedInteger('work_sla_minutes')->nullable();
            $table->unsignedInteger('work_sla_used_minutes')->default(0);
            $table->timestamp('in_progress_started_at')->nullable();
            $table->enum('work_sla_status', ['on_time', 'warning', 'breach', 'met'])
                ->default('on_time');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
