@extends('layout.app')
@section('content')
    <div class="course_learn container">
        <div class="course_title">
            <div class="home__about__title">
                <h2>{{ $course->name }}</h2>
                <div class="sub__title">
                    <p>К</p>
                    <p>У</p>
                    <p>Р</p>
                    <p>С</p>
                </div>
            </div>
        </div>
        <div class="course_learn_content">

            <div class="tabs">
                <!-- Прогресс-бар -->
                <div class="progress-bar">
                    <div class="progress" style="width: {{ $progress }}%"></div>
                    <span>{{ $progress }}% завершено</span>
                </div>
                @forelse ($course->lessons as $lesson)
                    @php
                        $isCompleted = auth()->user()->hasCompletedLesson($lesson->id);
                    @endphp
                    <div class="tab {{ $lesson->order == 1 ? 'active' : '' }} {{ $isCompleted ? 'completed' : '' }}"
                        data-lesson-id="{{ $lesson->id }}">
                        {{ $lesson->order }}. {{ $lesson->name }}
                        @if ($isCompleted)
                            <span class="checkmark">✓</span>
                        @endif
                    </div>
                @empty
                    <div class="tab active">Тем нет</div>
                @endforelse
            </div>

            <div class="tab__content">
                @forelse ($course->lessons as $lesson)
                    <div class="tab__item {{ $lesson->order == 1 ? 'active' : '' }}" id="lesson-{{ $lesson->id }}">
                        <p>{!! $lesson->content !!}</p>

                        <!-- Кнопка завершения урока -->
                        @if (!auth()->user()->hasCompletedLesson($lesson->id))
                            <form action="{{ route('lessons.complete', $lesson) }}" method="POST" class="mt-4">
                                @csrf
                                <button type="submit" class="btn btn-primary">Завершить урок</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="tab__item active">
                        <p>Тем нет</p>
                    </div>
                @endforelse
            </div>
        </div>
        {{-- <div class="course_learn_content">
            <div class="tabs">
                @forelse ($course->lessons as $lesson)
                    <div class="tab {{ $lesson->order == 1 ? 'active' : '' }} ">{{ $lesson->order }}. {{ $lesson->name }}
                    </div>
                @empty
                    <div class="tab active">Тем нет</div>
                @endforelse
            </div>
            <div class="tab__content">
                @forelse ($course->lessons as $lesson)
                    <div class="tab__item {{ $lesson->order == 1 ? 'active' : '' }}">
                        <p>{!! $lesson->content !!}</p>
                    </div>
                @empty
                    <div class="tab__item active">
                        <p>Тем нет</p>
                    </div>
                @endforelse
            </div>
        </div> --}}
    </div>
@endsection
