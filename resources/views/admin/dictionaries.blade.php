@extends('layouts.admin', ['pageTitle' => 'Жанры и страны', 'pageLead' => 'Значения, по которым фильтруется каталог'])
@section('content')
    <div class="admin-dictionaries">
        @foreach ([['Жанры', 'genre', $genres], ['Страны', 'country', $countries]] as [$heading, $kind, $items])
            <section class="admin-panel glass glass--card">
                <div class="admin-section-heading">
                    <h2>{{ $heading }}</h2><span class="admin-count">{{ $items->count() }}</span>
                </div>
                <form class="admin-dictionary-create" method="post" action="{{ route('admin.dictionaries.save', $kind) }}">
                    @csrf<x-admin.field label="Название" :name="$kind . '_name'" placeholder="Новое значение"
                        required /><x-admin.field :label="$kind === 'genre' ? 'Slug *' : 'Код страны *'" :name="$kind . '_key'" :placeholder="$kind === 'genre' ? 'fantastika' : 'BY'" :maxlength="$kind === 'genre' ? 100 : 2"
                        required /><x-admin.button type="submit">Добавить</x-admin.button></form>
                <div class="admin-dictionary-list">
                    @forelse($items as $item)
                        <details class="admin-dictionary-item">
                            <summary><span><strong>{{ $item->name }}</strong><small>{{ $kind === 'genre' ? $item->slug : $item->code }}
                                        · {{ $item->titles_count }} произв.</small></span><x-admin.icon name="edit" />
                            </summary>
                            <form class="admin-dictionary-edit" method="post"
                                action="{{ route('admin.dictionaries.save', [$kind, $item->id]) }}">@csrf
                                @method('put')<x-admin.field label="Название" :name="$kind . '_' . $item->id . '_name'" :value="$item->name"
                                    required /><x-admin.field :label="$kind === 'genre' ? 'Slug' : 'Код страны'" :name="$kind . '_' . $item->id . '_key'" :value="$kind === 'genre' ? $item->slug : $item->code"
                                    :maxlength="$kind === 'genre' ? 100 : 2" required />
                                <div class="admin-form-actions"><x-admin.button
                                        type="submit">Сохранить</x-admin.button><x-admin.button variant="danger"
                                        type="submit"
                                        form="delete-{{ $kind }}-{{ $item->id }}">Удалить</x-admin.button></div>
                            </form>
                            <form id="delete-{{ $kind }}-{{ $item->id }}" method="post"
                                action="{{ route('admin.dictionaries.save', [$kind, $item->id]) }}"
                                title="Удалить значение из справочника и произведений?">@csrf @method('delete')
                            </form>
                    </details>@empty<p class="admin-empty">Справочник пока пуст.</p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>
    <p class="admin-muted admin-footnote">Удаление значения убирает его из фильтров каталога и связей с произведениями. Сами
        произведения сохраняются.</p>
@endsection
