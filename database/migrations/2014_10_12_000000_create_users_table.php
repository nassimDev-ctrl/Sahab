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
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // عمود المفتاح الأساسي auto-increment
            $table->string('name'); // اسم المستخدم
            $table->string('image')->default(''); // صورة المستخدم، افتراضيًا فارغ
            $table->string('phone', 20)->unique(); // رقم الهاتف ويجب أن يكون فريدًا
            $table->integer('commission')->default(90); // العمولة، القيمة الافتراضية 90
            $table->string('supplier_code')->default(''); // كود المورد، افتراضيًا فارغ
            $table->enum('status', ['activated', 'deactivated'])->default('activated'); // حالة الحساب
            $table->enum('role', ['user', 'vendor'])->default('user'); // دور المستخدم
            $table->string('email')->unique()->nullable(); // البريد الإلكتروني، يمكن أن يكون فارغًا، ويجب أن يكون فريدًا إذا موجود
            $table->timestamp('email_verified_at')->nullable(); // وقت التحقق من البريد، يمكن أن يكون فارغًا
            $table->rememberToken(); // لحفظ التوكن الخاص بتذكر تسجيل الدخول
            $table->timestamps(); // created_at و updated_at
            $table->softDeletes(); // حذف منطقي (soft delete) بعمود deleted_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
