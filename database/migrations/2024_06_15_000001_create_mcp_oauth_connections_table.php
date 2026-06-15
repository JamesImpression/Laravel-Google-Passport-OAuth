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
        Schema::create('mcp_oauth_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('connection_name')->comment('User-friendly name for this MCP OAuth connection');
            $table->json('protected_resource_metadata')->nullable()->comment('PRM endpoints and scope information');
            $table->string('authorization_server_url')->comment('OAuth 2.1 authorization server endpoint');
            $table->string('callback_url')->comment('Redirect URI for this organization');
            $table->string('oauth_client_id')->nullable()->comment('Optional static OAuth 2.1 client ID');
            $table->text('oauth_client_secret')->nullable()->comment('Encrypted optional static OAuth 2.1 client secret');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mcp_oauth_connections');
    }
};
