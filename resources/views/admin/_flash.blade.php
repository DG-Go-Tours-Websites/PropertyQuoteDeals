@if (session('status'))<p class="adm-alert is-ok" role="status">{{ session('status') }}</p>@endif
@if ($errors->any())<ul class="adm-alert is-bad" role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
