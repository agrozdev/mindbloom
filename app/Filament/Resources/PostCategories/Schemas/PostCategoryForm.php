<?php

namespace App\Filament\Resources\PostCategories\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->live(onBlur: true)
                    ->maxLength(255)
                    ->afterStateUpdated(fn (string $operation, $state, callable $set) => $operation === 'create'
                        ? $set('slug', Str::slug($state, '-', 'bg'))
                        : null),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('meta_title')
                    ->label('SEO title')
                    ->helperText('Title shown in Google. Leave empty for the default „<name> — приказки с поука | MindBloom". ~50-60 characters.')
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('meta_description')
                    ->label('Meta description')
                    ->helperText('Shown in Google search results for this category page. Keep it specific to what\'s actually in this category, not a generic sentence. ~150-160 characters is the sweet spot.')
                    ->maxLength(255)
                    ->rows(3)
                    ->columnSpanFull(),
                RichEditor::make('intro')
                    ->label('Intro text')
                    ->helperText('Shown above the stories. A category WITH an intro is indexed by Google and listed in the sitemap; without one it stays hidden from search as a thin listing. Write ~150-250 words about what these stories are for.')
                    ->columnSpanFull(),
            ]);
    }
}
