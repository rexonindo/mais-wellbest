<?php
// app/Filament/Resources/NGRwkStandardResource.php

namespace App\Filament\Resources;

use App\Filament\Resources\NGRwkStandardResource\Pages;
use App\Models\NGRwkStandard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class NGRwkStandardResource extends Resource
{
    protected static ?string $model = NGRwkStandard::class;
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationLabel = 'NG And Rework Standard';
    protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';   
    protected static ?int $navigationSort = 11;

    protected static ?string $modelLabel       = 'NG / RWK Standard';
    protected static ?string $pluralModelLabel = 'NG / RWK Standards';
    protected static ?string $slug             = 'ng-rwk-standards';

    /* ---------------------------------------------------------------
     |  Input / Edit form (modal on the same page)
     * --------------------------------------------------------------- */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('std_flg')
                ->label('Std Flag')
                ->options(NGRwkStandard::flagOptions())
                ->required()
                ->live(),

            Forms\Components\Select::make('itm_grp')
                ->label('Item Group')
                ->options(fn () => NGRwkStandard::itemGroupOptions())
                ->searchable()
                ->required()
                // enforce UNIQUE KEY (std_flg, itm_grp)
                ->unique(
                    table: 'stdngrwk_tbl',
                    column: 'itm_grp',
                    ignoreRecord: true,
                    modifyRuleUsing: fn (Unique $rule, Get $get) =>
                        $rule->where('std_flg', $get('std_flg')),
                )
                ->validationMessages([
                    'unique' => 'This Std Flag + Item Group combination already exists.',
                ]),

            Forms\Components\TextInput::make('std_val')
                ->label('Std Value')
                ->numeric()
                ->step(0.000001)
                ->required(),
        ])->columns(3);
    }

    /* ---------------------------------------------------------------
     |  Editable grid
     * --------------------------------------------------------------- */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\SelectColumn::make('std_flg')
                    ->label('Std Flag')
                    ->options(NGRwkStandard::flagOptions())
                    ->selectablePlaceholder(false)
                    ->rules(fn ($record) => [
                        'required',
                        Rule::unique('stdngrwk_tbl', 'std_flg')
                            ->where('itm_grp', $record?->itm_grp)
                            ->ignore($record?->id),
                    ])
                    ->sortable()
                    ->searchable(),

                Tables\Columns\SelectColumn::make('itm_grp')
                    ->label('Item Group')
                    ->options(fn () => NGRwkStandard::itemGroupOptions())
                    ->selectablePlaceholder(false)
                    ->rules(fn ($record) => [
                        'required',
                        'max:50',
                        Rule::unique('stdngrwk_tbl', 'itm_grp')
                            ->where('std_flg', $record?->std_flg)
                            ->ignore($record?->id),
                    ])
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextInputColumn::make('std_val')
                    ->label('Std Value')
                    ->type('number')
                    ->step(0.000001)
                    ->rules(['required', 'numeric'])
                    ->alignEnd()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_by')
                    ->label('Created By')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_by')
                    ->label('Updated By')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('itm_grp')
            ->filters([
                Tables\Filters\SelectFilter::make('std_flg')
                    ->label('Std Flag')
                    ->options(NGRwkStandard::flagOptions()),
                Tables\Filters\SelectFilter::make('itm_grp')
                    ->label('Item Group')
                    ->options(fn () => NGRwkStandard::itemGroupOptions())
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->paginated([25, 50, 100, 'all']);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageNGRwkStandards::route('/'),
        ];
    }
}