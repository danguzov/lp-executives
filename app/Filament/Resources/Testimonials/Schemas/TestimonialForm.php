<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use App\Models\Testimonial;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Company')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('category')
                            ->maxLength(255),
                        FileUpload::make('logo')
                            ->disk('assets')
                            ->directory('media/testimonials')
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'])
                            ->helperText('Shown on the card and in the logo strip. Leave empty to use the company name.'),
                        TextInput::make('url')
                            ->label('Website')
                            ->url()
                            ->maxLength(255),
                    ]),
                Section::make('Card')
                    ->schema([
                        TextInput::make('title')
                            ->label('Title')
                            ->maxLength(255)
                            ->helperText('Optional. Shown as the headline above the white boxes.'),
                        Repeater::make('stats')
                            ->label('White boxes')
                            ->schema([
                                TextInput::make('value')
                                    ->required()
                                    ->maxLength(40),
                                TextInput::make('label')
                                    ->required()
                                    ->maxLength(80),
                            ])
                            ->defaultItems(0)
                            ->addActionLabel('Add box'),
                        Textarea::make('body')
                            ->rows(4),
                        Textarea::make('quote')
                            ->rows(5)
                            ->helperText('Leave a blank line between paragraphs.'),
                        TextInput::make('author')
                            ->maxLength(255),
                        TextInput::make('role')
                            ->maxLength(255),
                    ]),
                Section::make('Full story')
                    ->description('Fill either field to show Full story on the card. It opens into these two columns.')
                    ->schema([
                        Textarea::make('approach')
                            ->label('Our approach')
                            ->rows(5),
                        Textarea::make('impact')
                            ->label('The impact')
                            ->rows(5),
                    ]),
                Section::make('Publishing')
                    ->schema([
                        TextInput::make('sort_order')
                            ->numeric()
                            ->required()
                            ->default(fn (): int => ((int) Testimonial::query()->max('sort_order')) + 1),
                        Toggle::make('is_published')
                            ->label('Published')
                            ->default(true),
                    ]),
            ]);
    }
}
