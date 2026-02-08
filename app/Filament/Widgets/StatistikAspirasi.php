<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Aspirasis\Pages\ListAspirasis;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Aspirasi;
use App\Models\User;
use App\Models\Kategori;


class StatistikAspirasi extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
             // Total Aspirasi
            Stat::make('Total Aspirasi', Aspirasi::count())
            ->description('Total seluruh aspirasi yang masuk ke sistem')
            ->descriptionIcon('heroicon-m-user-group')
            ->color('primary'),

            // Status Pending
            Stat::make('Aspirasi Pending', Aspirasi::where('status', 'pending')->count())
            ->description('Aspirasi yang belum ditindaklanjuti oleh admin')
            ->descriptionIcon('heroicon-o-clock')
            ->color('danger'),

            // Status Proses
            Stat::make('Aspirasi Proses', Aspirasi::where('status', 'proses')->count())
            ->description('Aspirasi yang sedang ditindaklanjuti oleh admin')
            ->descriptionIcon('heroicon-o-cog')
            ->color('info'),

            // Status Selesai
            Stat::make('Aspirasi Selesai', Aspirasi::where('status', 'selesai')->count())
            ->description('Aspirasi yang telah ditindaklanjuti oleh admin')
            ->descriptionIcon('heroicon-o-check-circle')
            ->color('success'),

            // Total User
            Stat::make('Total User', User::count())
            ->description('Total seluruh user terdaftar di sistem')
            ->descriptionIcon('heroicon-m-users')
            ->color('primary'),

            Stat::make('Total Kategori', Kategori::count())
            ->description('Total seluruh kategori aspirasi di sistem')
            ->descriptionIcon('heroicon-o-folder')
            ->color('primary'),

            // ListAspirasis::getStatistikAspirasi(),
        ];
    }
}
