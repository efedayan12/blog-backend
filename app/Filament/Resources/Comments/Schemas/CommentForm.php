<?php

namespace App\Filament\Resources\Comments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CommentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Yazan')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('post_id')
                    ->label('Yazı')
                    ->relationship('post', 'title')
                    ->required(),
                Textarea::make('content')
                    ->label('Yorum')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label('Onaylı'),
            ]);
    }
}
