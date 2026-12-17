<?php

namespace App\Filament\Resources\Enquiries\Schemas;

use App\Models\Enquiry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EnquiryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Parent')
                    ->schema([
                        TextEntry::make('parent_name')->label('Name'),
                        TextEntry::make('phone')
                            ->url(fn (Enquiry $record) => 'https://wa.me/'.preg_replace('/^0/', '60', preg_replace('/\D/', '', $record->phone)))
                            ->openUrlInNewTab()
                            ->helperText('Tap to WhatsApp'),
                        TextEntry::make('email')->label('Email address')->placeholder('-'),
                    ]),
                Section::make('Child')
                    ->schema([
                        TextEntry::make('child_name')->label('Name'),
                        TextEntry::make('child_dob')
                            ->label('Date of birth')
                            ->date('j M Y')
                            ->helperText(fn (Enquiry $record) => $record->childAge()),
                        TextEntry::make('programme')->label('Care needed')->formatStateUsing(fn (string $state) => Enquiry::PROGRAMMES[$state] ?? $state),
                        TextEntry::make('start_term')->label('Wants to start')
                            ->formatStateUsing(fn (?string $state) => Enquiry::START_TERMS[$state] ?? $state)
                            ->placeholder('-'),
                    ]),
                TextEntry::make('message')->label('Message from parent')->placeholder('-')->columnSpanFull(),
                Section::make('Follow-up')
                    ->schema([
                        TextEntry::make('status')->badge()->formatStateUsing(fn (string $state) => Enquiry::STATUSES[$state] ?? $state),
                        TextEntry::make('notes')->label('Internal notes')->placeholder('-'),
                        TextEntry::make('created_at')->label('Received')->dateTime('j M Y, g:i a'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
