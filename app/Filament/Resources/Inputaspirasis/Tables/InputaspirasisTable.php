<?php

namespace App\Filament\Resources\Inputaspirasis\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InputaspirasisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable()
                ->label('ID'),
                TextColumn::make('nis')
                ->label('NIS'),
                TextColumn::make('kategori.nama_kategori')
                ->label('Kategori')->searchable(),
                TextColumn::make('lokasi')
                ->label('Lokasi'),
                TextColumn::make('keterangan')
                ->label('Keterangan')
                ->limit(50),
                 TextColumn::make('status')
                ->label('Status')->badge()->sortable(),
                TextColumn::make('feedback')
                ->label('Respon Admin')
                ->placeholder(' Belum ada respon')
                ->limit(50),
            ])

            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
