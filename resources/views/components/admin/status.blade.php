@props(['active', 'yes' => 'Опубликовано', 'no' => 'Черновик'])
<span @class(['admin-status', 'admin-status--active' => $active])>{{ $active ? $yes : $no }}</span>
