@extends('layout.app')
@section('content')
    <div class="form_page container">
        <div class="form_item">
            <h3>Изменение статуса заявки</h3>
            <form action="{{ route('orders.update', $order->id) }}" method="POST" class="form">
                @csrf
                @method('PUT')
                <div class="form_lab">
                    <label for="status">Статус</label>
                    <select name="status" id="status">
                        <option value="новый" {{ $order->status == 'новый' ? 'selected' : '' }}>Новый</option>
                        <option value="одобрен" {{ $order->status == 'одобрен' ? 'selected' : '' }}>Одобрен</option>
                        <option value="отклонен" {{ $order->status == 'отклонен' ? 'selected' : '' }}>Отклонен</option>
                    </select>
                    @error('status')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form_lab">
                    <label for="reason">Причина отмены</label>
                    <textarea name="reason" id="reason">{{ old('reason', $order->reason) }}</textarea>
                    @error('reason')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form_btns">
                    <a href="{{ route('orders.index') }}" class="btn active">Назад</a>
                    <input type="submit" class="btn" value="Сохранить">
                </div>
            </form>
        </div>
    </div>
@endsection
