<?php

namespace App\Filament\Widgets;


use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ShortcutAdmin extends BaseWidget
{
    protected static ?int $sort = -2;
    protected function getStats(): array
    {
        return [
            Stat::make('Tambah Produk', 'Input Menu Baru')
                ->description('Klik untuk buka form input')
                ->descriptionIcon('heroicon-m-plus-circle', IconPosition::Before)
                ->color('success')
                ->extraAttributes([
                    'class' => 'cursor-pointer hover:scale-105 transition',
                    'onclick' => "window.location.href='/admin/products/create'",
                ]),

            Stat::make('Kelola Produk', 'Edit & Hapus')
                ->description('Lihat semua daftar menu')
                ->descriptionIcon('heroicon-m-cake', IconPosition::Before)
                ->color('info')
                ->extraAttributes([
                    'class' => 'cursor-pointer hover:scale-105 transition',
                    'onclick' => "window.location.href='/admin/products'",
                ]),

            Stat::make('Data Pesanan', 'Cek Transaksi')
                ->description('Lihat riwayat orderan')
                ->descriptionIcon('heroicon-m-shopping-cart', IconPosition::Before)
                ->color('warning')
                ->extraAttributes([
                    'class' => 'cursor-pointer hover:scale-105 transition',
                    'onclick' => "window.location.href='/admin/orders'",
                ]),
        ];
    }
}