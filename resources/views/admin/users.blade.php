@extends('layouts.admin', ['pageTitle' => 'Пользователи', 'pageLead' => 'Учётные записи сайта'])
@section('content')
    <p class="admin-notice">
        Заблокированный пользователь не может смотреть видео и пользоваться личным кабинетом.</p>
    <form class="admin-panel admin-filters glass glass--card" action="{{ route('admin.users') }}" method="get"><x-admin.field
            label="Поиск по логину или email" name="q" :value="request('q')" type="search"
            placeholder="Логин или email" /><label class="field"><span class="field-label">Роль</span><select
                class="field-input" name="role">
                <option value="">Все роли</option>
                <option value="admin" @selected(request('role') === 'admin')>Администратор</option>
                <option value="user" @selected(request('role') === 'user')>Пользователь</option>
            </select></label><label class="field"><span class="field-label">Статус</span><select class="field-input"
                name="status">
                <option value="">Все статусы</option>
                <option value="active" @selected(request('status') === 'active')>Активные</option>
                <option value="blocked" @selected(request('status') === 'blocked')>Заблокированные</option>
            </select></label><x-admin.button type="submit">Найти</x-admin.button><a class="admin-link"
            href="{{ route('admin.users') }}">Сбросить</a></form>
    <section class="admin-panel admin-table-panel glass glass--card">
        <div class="admin-table-scroll" tabindex="0">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Пользователь</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Регистрация</th>
                        <th>Статус</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <div class="admin-user-cell"><img src="{{ $user->avatarUrl() }}" alt=""
                                        width="36"
                                        height="36"><span><strong>{{ $user->username }}</strong><small>{{ $user->name }}</small></span>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->isAdmin() ? 'Администратор' : 'Пользователь' }}</td>
                            <td>{{ $user->created_at?->format('d.m.Y') }}</td>
                            <td><x-admin.status :active="!$user->is_blocked" yes="Активен" no="Заблокирован" /></td>
                            <td>
                                @if ($user->id === auth()->id())
                                <span class="admin-muted">Ваш аккаунт</span>@else<form method="post"
                                        action="{{ route('admin.users.save', $user) }}"
                                        title="Изменить доступ пользователя к сайту?">@csrf @method('patch')<input
                                            type="hidden" name="is_blocked"
                                            value="{{ $user->is_blocked ? 0 : 1 }}"><x-admin.button variant="ghost"
                                            class="admin-button--small"
                                            type="submit">{{ $user->is_blocked ? 'Разблокировать' : 'Заблокировать' }}</x-admin.button>
                                    </form>
                                @endif
                            </td>
                    </tr>@empty<tr>
                            <td colspan="6" class="admin-empty">Пользователи не найдены.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>{{ $users->links() }}
@endsection
