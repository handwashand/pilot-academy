<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__t('admin_common.name'))
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->label(__t('admin_common.email'))
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                TextInput::make('password')
                    ->label(__t('admin_people.users.password'))
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn ($state): bool => filled($state))
                    ->maxLength(255)
                    ->helperText(__t('admin_people.users.password_help')),

                Select::make('company_id')
                    ->label(__t('admin_common.company'))
                    ->relationship('company', 'name')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('name')->label(__t('admin_people.companies.name'))->required(),
                        TextInput::make('region')->label(__t('admin_people.companies.region')),
                        TextInput::make('industry')->label(__t('admin_people.companies.industry')),
                    ])
                    ->helperText(__t('admin_people.users.company_help')),

                // Only a superadmin is offered Superadmin, and the in() rule
                // refuses it from anyone else even if the request is forged.
                // A superadmin may not take the role off themselves, so the
                // academy is never left without one by a slip.
                Select::make('role')
                    ->label(__t('admin_people.users.role'))
                    ->options(fn (): array => auth()->user()?->assignableRoleLabels() ?? [])
                    ->in(fn (): array => array_keys(auth()->user()?->assignableRoleLabels() ?? []))
                    ->default(User::ROLE_LEARNER)
                    ->required()
                    ->live()
                    ->disabled(fn (?User $record): bool => $record?->isSuperadmin() && $record->is(auth()->user()))
                    ->dehydrated(fn (?User $record): bool => ! ($record?->isSuperadmin() && $record->is(auth()->user())))
                    ->helperText(fn (?User $record): string => $record?->isSuperadmin() && $record->is(auth()->user())
                        ? __t('admin_people.users.role_own_superadmin')
                        : __t('admin_people.users.role_help')),

                Select::make('products')
                    ->label(__t('admin_people.users.products'))
                    ->relationship('products', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->columnSpanFull()
                    ->visible(fn ($get): bool => $get('role') === User::ROLE_CREATOR)
                    ->helperText(__t('admin_people.users.products_help')),

                CheckboxList::make('permission_names')
                    ->label(__t('admin_people.users.permissions'))
                    ->options([
                        User::PERMISSION_LANGUAGES_MANAGE => __t('admin_people.users.manage_languages'),
                        User::PERMISSION_TRANSLATIONS_MANAGE => __t('admin_people.users.manage_translations'),
                        User::PERMISSION_MAIL_CHECK => __t('admin_people.users.check_mail'),
                        User::PERMISSION_DESCRIPT_TRANSLATE => __t('admin_people.users.use_descript_translation'),
                        User::PERMISSION_DESCRIPT_COURSE => __t('admin_people.users.use_descript_course'),
                        User::PERMISSION_DEEPL_TRANSLATE => __t('admin_people.users.use_deepl_translation'),
                        User::PERMISSION_AI_TRANSLATE => __t('admin_people.users.use_ai_translation'),
                        User::PERMISSION_VIDEO_DOWNLOAD => __t('admin_people.users.download_videos'),
                        User::PERMISSION_RECYCLE_BIN => __t('admin_people.users.use_recycle_bin'),
                        User::PERMISSION_CERTIFICATES_DELETE => __t('admin_people.users.delete_certificates'),
                        User::PERMISSION_SECURITY_VIEW => __t('admin_people.users.view_security_log'),
                    ])
                    ->helperText(fn ($get): string => $get('role') === User::ROLE_SUPERADMIN
                        ? __t('admin_people.users.permissions_superadmin')
                        : __t('admin_people.users.permissions_help'))
                    ->dehydrated(false)
                    ->afterStateHydrated(function (CheckboxList $component, ?User $record): void {
                        $component->state($record?->permissions()->pluck('permission')->all() ?? []);
                    })
                    ->visible(fn (): bool => (bool) auth()->user()?->isAdmin())
                    ->columnSpanFull(),

                // Badges are given by App\Actions\AwardBadges; shown here, never edited.
                TextEntry::make('earned_badges')
                    ->label(__t('admin_people.users.badges'))
                    ->state(fn (?User $record): array => $record?->badges
                        ->map(fn ($badge): string => $badge->label().' · '.$badge->awarded_at->isoFormat('ll'))
                        ->all() ?? [])
                    ->placeholder(__t('admin_people.users.no_badges'))
                    ->listWithLineBreaks()
                    ->bulleted()
                    ->visible(fn (?User $record): bool => (bool) $record?->isLearner() && (bool) auth()->user()?->isAdmin())
                    ->columnSpanFull(),
            ]);
    }
}
