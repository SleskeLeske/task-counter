<?php

namespace App\Filament\Resources;

use Illuminate\Support\Str;
use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationGroup = 'Brukere';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->email()
                    ->required(),
                Forms\Components\DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->required(),
                Toggle::make('is_admin')
                    ->required()
                    ->default(false),
                Toggle::make('is_super_admin')
                    ->required()
                    ->default(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email_verified_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('is_admin')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('is_super_admin')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    BulkAction::make('forceDelete')
                        ->requiresConfirmation()
                        ->action(fn(Collection $records) => $records->each->forceDelete())
                        ->color('danger')
                        ->icon('heroicon-o-trash')
                        ->hidden(!Auth::user()->is_super_admin), // Hide for super admins
                ]),
                BulkAction::make('send_new_login_info')
                    ->label('Send ny påloggingsinfo')
                    ->action(function ($records) {
                        foreach ($records as $user) {
                            // Generate a new password or any other logic you want
                            $newPassword = Str::random(12);

                            // Ensure the password is hashed
                            $newHashedPassword = bcrypt($newPassword);
                            // Update the user's password
                            $user->password = $newHashedPassword;
                            $user->save();
                            // Send notification

                            $user->notify(new \App\Notifications\NewLoginInfo($user, $newPassword));
                        }
                        Notification::make()
                            ->title('Ny påloggingsinfo sendt')
                            ->body('En ny påloggingsinfo er sendt til de valgte brukerne.')
                            ->success()
                            ->send();
                    })
                    ->requiresConfirmation(),


            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
