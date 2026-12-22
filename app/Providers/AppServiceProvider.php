<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // =====================================
        // OBSERVER
        // =====================================

        // Observer Produk
        \App\Models\Produk::observe(
            \App\Observers\AuditLogObserver::class
        );

        // Observer Transaksi
        \App\Models\Transaksi::observe(
            \App\Observers\TransaksiObserver::class
        );


        // =====================================
        // MIGRATION FOLDERS
        // =====================================

        $this->loadMigrationsFrom([

            // Folder utama
            database_path('migrations'),

            // 01. User
            database_path('migrations/User'),

            // 02. Master Data
            database_path('migrations/Master_data/Atribut_Produk'),
            database_path('migrations/Master_data/Kategori'),
            database_path('migrations/Master_data/Produk'),
            database_path('migrations/Master_data/Supplier'),

            // 03. Transaksi
            database_path('migrations/Transaksi'),

            // 04. Stock Opname
            database_path('migrations/Stock_opname'),

            // 05. System
           database_path('migrations/System'),
        ]);
    }
}
