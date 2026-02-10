<?php

namespace App\Filament\Resources\Recipes\Tables;

use App\Models\Ingredient;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RecipesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('category.name')
                    ->searchable(),
                ImageColumn::make('author.photo')
                    ->circular(),
                
                // TextColumn::make('slug')
                //     ->searchable(),
                ImageColumn::make('thumbnail')
                    ->searchable(),
                // TextColumn::make('url_video')
                //     ->searchable(),
                // TextColumn::make('url_file')
                //     ->searchable(),
                
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // TrashedFilter::make(),
                SelectFilter::make('recipe_author_id')
                    ->label('Author')
                    ->relationship('author', 'name'),
                
                SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name'),

                SelectFilter::make('ingredient_id')
                    ->label('Ingredient')
                    ->options(Ingredient::pluck('name', 'id'))
                    ->query(function (Builder $query, array $data){
                        if($data['value']) {
                            $query->whereHas('recipeIngredients', function ($query) use ($data) {
                                $query->where('ingredient_id', $data['value']);
                            });
                        }
                    }),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
