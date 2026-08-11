@extends(backpack_view('blank'))

@section('header')
    <section class="container-fluid">
        <h2>System announcement</h2>
        <p class="text-muted">Publish one clear update across PayFlow. Saving an active message shows it again to everyone.</p>
    </section>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('backpack.announcements.publish') }}" class="card">
            @csrf
            <div class="card-body">
                <div class="form-group mb-3">
                    <label>Short heading</label>
                    <input name="title" class="form-control" maxlength="120" value="{{ old('title', $announcement?->title) }}" placeholder="What’s new in PayFlow">
                </div>
                <div class="form-group mb-3">
                    <label>Message</label>
                    <textarea name="message" class="form-control" rows="4" maxlength="1000" placeholder="Tell users what changed…">{{ old('message', $announcement?->message) }}</textarea>
                    <small class="text-muted">Plain text only. Keep it brief and easy to understand.</small>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>Style</label>
                        <select name="style" class="form-control">
                            @foreach(['success' => 'PayFlow green', 'info' => 'Information', 'warning' => 'Important', 'danger' => 'Urgent'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('style', $announcement?->style ?? 'success') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3"><label>Show from (optional)</label><input type="datetime-local" name="starts_at" class="form-control" value="{{ old('starts_at', $announcement?->starts_at?->format('Y-m-d\TH:i')) }}"></div>
                    <div class="col-md-4 mb-3"><label>Hide after (optional)</label><input type="datetime-local" name="ends_at" class="form-control" value="{{ old('ends_at', $announcement?->ends_at?->format('Y-m-d\TH:i')) }}"></div>
                </div>
                <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $announcement?->is_active ?? true))> Show this announcement to users</label>
            </div>
            <div class="card-footer d-flex justify-content-end">
                <button class="btn btn-success">Save announcement</button>
            </div>
        </form>
    </div>
</div>
@endsection
