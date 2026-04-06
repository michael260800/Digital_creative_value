<?php

namespace App\Filament\Resources;

use App\Models\Lead;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Pages;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Lead / Prospek';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationBadgeColor = 'success';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'new')->count() ?: null;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Info Lead')->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->label('Nama')
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->label('Email')
                    ->maxLength(255),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->label('Telepon')
                    ->maxLength(255),
                Forms\Components\TextInput::make('university')
                    ->label('Universitas/Perusahaan')
                    ->maxLength(255),
            ])->columns(2),
            Forms\Components\Section::make('Detail Pesanan')->schema([
                Forms\Components\Select::make('service_id')
                    ->relationship('service', 'name')
                    ->label('Layanan'),
                Forms\Components\Select::make('package_id')
                    ->relationship('package', 'name')
                    ->label('Paket'),
                Forms\Components\TextInput::make('budget')
                    ->label('Budget')
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(3),
            ])->columns(2),
            Forms\Components\Section::make('Status & Notes')->schema([
                Forms\Components\Select::make('status')
                    ->options([
                        'new' => 'Lead Baru',
                        'contacted' => 'Sudah Dihubungi',
                        'converted' => 'Konversi',
                        'lost' => 'Hilang',
                    ])
                    ->default('new'),
                Forms\Components\TextInput::make('source')
                    ->label('Sumber')
                    ->default('contact_form')
                    ->maxLength(255),
                Forms\Components\DateTimePicker::make('contacted_at')
                    ->label('Waktu Hubungi'),
                Forms\Components\Textarea::make('notes')
                    ->label('Catatan Internal')
                    ->rows(3)
                    ->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label('Nama'),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->label('Email'),
                Tables\Columns\TextColumn::make('service.name')
                    ->label('Layanan'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'gray',
                        'contacted' => 'info',
                        'converted' => 'success',
                        'lost' => 'danger',
                    })
                    ->label('Status'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->label('Tanggal'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'new' => 'Lead Baru',
                        'contacted' => 'Sudah Dihubungi',
                        'converted' => 'Konversi',
                        'lost' => 'Hilang',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListLeads::route('/'),
            'create' => Pages\CreateLead::route('/create'),
            'edit'   => Pages\EditLead::route('/{record}/edit'),
        ];
    }
}
