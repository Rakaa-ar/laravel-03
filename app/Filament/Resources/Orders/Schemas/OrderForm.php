<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Status & Pengiriman')
                    ->description('Perbarui status pesanan dan masukkan nomor resi saat barang dikirim.')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->label('Status Pesanan')
                            ->options([
                                'pending' => 'Menunggu Bayar',
                                'paid' => 'Sudah Dibayar',
                                'packing' => 'Dikemas',
                                'shipped' => 'Dikirim',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ])
                            ->required()
                            ->native(false),
                        TextInput::make('tracking_number')
                            ->label('No. Resi')
                            ->placeholder('Contoh: JNE123456789')
                            ->maxLength(100),
                    ]),

                Section::make('Informasi Pesanan')
                    ->columns(3)
                    ->schema([
                        TextInput::make('order_number')
                            ->label('No. Pesanan')
                            ->disabled(),
                        Select::make('user_id')
                            ->label('Customer')
                            ->relationship('user', 'name')
                            ->disabled(),
                        TextInput::make('total_amount')
                            ->label('Total Bayar')
                            ->prefix('Rp')
                            ->numeric()
                            ->disabled(),
                    ]),

                Section::make('Data Penerima')
                    ->columns(2)
                    ->schema([
                        TextInput::make('shipping_name')
                            ->label('Nama Penerima')
                            ->disabled(),
                        TextInput::make('shipping_phone')
                            ->label('No. HP / WhatsApp')
                            ->disabled(),
                        Textarea::make('shipping_address')
                            ->label('Alamat Lengkap')
                            ->rows(3)
                            ->disabled()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
