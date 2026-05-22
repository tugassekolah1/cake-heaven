<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Support\Facades\FilamentView;
use Illuminate\Support\Facades\Blade;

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
        // 1. FIX UNTUK ERROR STREAM LIVEWIRE DI INFINITYFREE
        // Paksa Livewire pakai disk public untuk file upload temporary
        config(['livewire.temporary_file_upload.disk' => 'public']);
        config(['livewire.temporary_file_upload.directory' => 'livewire-tmp']);


        // 2. SUNTIKAN TOMBOL FILAMENT LU (JANGAN SAKTI)
        FilamentView::registerRenderHook(
            'panels::user-menu.before', // Posisinya di sebelah kiri menu profil
            fn (): string => Blade::render('
                <a href="{{ route("admin.dashboard") }}" 
                   style="margin-right: 1rem; display: flex; align-items: center; gap: 0.5rem; background-color: #db2777; color: white; padding: 0.5rem 1rem; border-radius: 0.75rem; font-size: 0.875rem; font-weight: 700; transition: all 0.2s;"
                   onmouseover="this.style.backgroundColor=\'#be185d\'"
                   onmouseout="this.style.backgroundColor=\'#db2777\'">
                    <svg xmlns="http://www.w3.org/2000/svg" style="height: 1.25rem; width: 1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard CakeHeaven
                </a>
            '),
        );
    }
}