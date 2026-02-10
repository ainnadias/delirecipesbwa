<?php

namespace App\Filament\Resources\Recipes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class RecipeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                FileUpload::make('thumbnail')
                    ->image()
                    ->disk('public')
                    ->required(),
                
                Textarea::make('about')
                    ->required()
                    ->rows(10)
                    ->cols(20),
                
                //Many to many relationship
                Repeater::make('recipeIngredients')
                    ->relationship()
                    ->schema([
                        Select::make('ingredient_id')
                            ->relationship('ingredient', 'name')
                            ->required(),
                    ]),

                Repeater::make('photos')
                    ->relationship('photos')
                    ->schema([
                        FileUpload::make('photo')
                            ->disk('public')
                            ->required(),
                    ]),
                
                Select::make('recipe_author_id')
                    ->relationship('author', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                    // ->numeric(),
                
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('url_video')
                    ->required()
                    ->maxLength(255),

                FileUpload::make('url_file')
                    ->downloadable()
                    ->disk('public')
                    ->uploadingMessage('Uploading recipes...')
                    ->acceptedFileTypes(['application/pdf'])
                    ->required(),
                     
            ]);
    }
}
