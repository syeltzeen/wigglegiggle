<?php

namespace App\Filament\Resources\Enquiries\Schemas;

use App\Models\Enquiry;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EnquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Follow-up')
                    ->schema([
                        Select::make('status')
                            ->options(Enquiry::STATUSES)
                            ->required()
                            ->default('new'),
                        Textarea::make('notes')
                            ->label('Internal notes')
                            ->rows(3),
                    ])
                    ->columnSpanFull(),
                Section::make('Parent')
                    ->schema([
                        TextInput::make('parent_name')->required()->maxLength(100),
                        TextInput::make('phone')->tel()->required()->maxLength(30),
                        TextInput::make('email')->label('Email address')->email()->maxLength(150),
                    ]),
                Section::make('Child')
                    ->schema([
                        TextInput::make('child_name')->required()->maxLength(100),
                        DatePicker::make('child_dob')->label('Date of birth')->required(),
                        Select::make('programme')->label('Care needed')->options(Enquiry::PROGRAMMES)->required(),
                        Select::make('start_term')->label('Wants to start')->options(Enquiry::START_TERMS),
                    ]),
                Textarea::make('message')->label('Message from parent')->columnSpanFull(),
            ]);
    }
}
