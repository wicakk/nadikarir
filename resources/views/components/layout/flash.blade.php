@if(session('ok'))<x-ui.alert t="ok" role="status">{{ session('ok') }}</x-ui.alert>@endif
@if($errors->any())<x-ui.alert t="bad" role="alert">{{ $errors->first() }}</x-ui.alert>@endif
