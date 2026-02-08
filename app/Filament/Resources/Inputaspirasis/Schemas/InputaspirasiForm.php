<?php

namespace App\Filament\Resources\Inputaspirasis\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InputaspirasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nis')
                    ->label('NIS')
                    ->required(),
                Select::make('id_kategori')
                    ->label('Kategori')
                    ->required()
                    ->relationship('kategori', 'nama_kategori')
                    ->placeholder('Masukkan ID Kategori'),
                TextInput::make('lokasi')
                    ->label('Lokasi')
                    ->required(),
                TextInput::make('keterangan')
                    ->label('Keterangan')
                    ->required(),
            ]);
    }
}
