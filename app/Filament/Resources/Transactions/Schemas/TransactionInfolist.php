<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TransactionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label('User'),
                TextEntry::make('invoice_number'),
                TextEntry::make('transaction_type')
                    ->badge(),
                TextEntry::make('shipping_cost')
                    ->money(),
                TextEntry::make('address.id')
                    ->label('Address')
                    ->placeholder('-'),
                TextEntry::make('total_price')
                    ->money(),
                TextEntry::make('tax')
                    ->numeric(),
                TextEntry::make('discount')
                    ->numeric(),
                TextEntry::make('final_price')
                    ->money(),
                TextEntry::make('payment_method')
                    ->badge(),
                TextEntry::make('payment_proof')
                    ->placeholder('-'),
                TextEntry::make('payment_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
