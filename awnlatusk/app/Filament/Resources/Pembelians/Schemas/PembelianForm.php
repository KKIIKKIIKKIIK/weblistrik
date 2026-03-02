<?php

namespace App\Filament\Resources\Pembelians\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PembelianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_pembelian')->required()->unique(ignorable:fn(
$record)=>$record)
->disabledOn('edit'),
Select::make('produk_id')
->relationship('produk', 'nama')
->disabledOn('edit')
->required(),
TextInput::make('banyak')->required()->numeric()->disabledOn('edit'),
TextInput::make('bayar')->required()->numeric()->disabledOn('edit'),
Select::make('user_id')

->relationship('user', 'name')
->disabledOn('edit')
->required(),
Select::make('status')
->options([
'Verifikasi' => 'Verifikasi',
'Proses' => 'Proses',
'Kirim' => 'Kirim',
'Sampai' => 'Sampai',
'Selesai' => 'Selesai',
])->required(),
            ]);
    }
}
