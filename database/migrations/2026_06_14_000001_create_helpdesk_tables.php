<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Ticket Categories
        Schema::create('hd_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->index();
            $table->string('name');
            $table->string('color')->default('#3B82F6');
            $table->string('status')->default('active');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Ticket Priorities (includes response and resolution SLA hour limits)
        Schema::create('hd_priorities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->index();
            $table->string('name');
            $table->string('color')->default('#6B7280'); // Tailwind gray
            $table->integer('sla_hours')->default(24);
            $table->string('status')->default('active');
            $table->integer('respond_within_hours')->default(24);
            $table->integer('resolve_within_hours')->default(72);
            $table->timestamps();
        });

        // 3. Ticket Statuses
        Schema::create('hd_statuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->index();
            $table->string('name');
            $table->string('color')->default('#3B82F6'); // Tailwind blue
            $table->boolean('is_closed')->default(false);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        // 4. Support Tickets
        Schema::create('hd_tickets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->index();
            $table->string('ticket_number')->unique();
            $table->unsignedBigInteger('customer_id')->nullable()->index(); // references crm_customers
            $table->unsignedBigInteger('user_id')->nullable()->index(); // references users (assigned agent)
            $table->unsignedBigInteger('category_id')->index();
            $table->unsignedBigInteger('priority_id')->index();
            $table->unsignedBigInteger('status_id')->index();
            $table->string('subject');
            $table->text('description');
            $table->timestamp('sla_deadline')->nullable();
            $table->integer('rating')->nullable(); // 1 to 5 stars
            $table->text('feedback')->nullable(); // Customer review text
            $table->timestamps();
            $table->softDeletes();
        });

        // 5. Ticket Replies (Timeline)
        Schema::create('hd_ticket_replies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ticket_id')->index();
            $table->unsignedBigInteger('user_id')->nullable()->index(); // If agent replied
            $table->unsignedBigInteger('customer_id')->nullable()->index(); // If customer replied
            $table->text('message');
            $table->timestamps();
        });

        // 6. Canned Responses (Shortcut templates)
        Schema::create('hd_canned_responses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->index();
            $table->string('shortcut')->index(); // e.g. "/greet"
            $table->string('title');
            $table->text('message');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hd_canned_responses');
        Schema::dropIfExists('hd_ticket_replies');
        Schema::dropIfExists('hd_tickets');
        Schema::dropIfExists('hd_statuses');
        Schema::dropIfExists('hd_priorities');
        Schema::dropIfExists('hd_categories');
    }
};
