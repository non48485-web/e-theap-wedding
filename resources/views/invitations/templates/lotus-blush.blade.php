@extends('layouts.app')

@section('title', $event->title_km . ' • ' . $event->groom_name . ' & ' . $event->bride_name)

@section('content')
    @include('invitations.partials.invitation-core', [
        'theme' => [
            'emblem' => '🪷',
            'outer_bg' => 'bg-rose-950',
            'frame_bg' => 'bg-[#FDF4F6]',
            'frame_text' => 'text-[#4F1826]',
            'cover_bg' => 'bg-gradient-to-b from-[#9D3C55] via-[#B24964] to-[#6E2136]',
            'cover_text' => 'text-rose-50',
            'cover_title' => 'text-[#FFE8EE]',
            'cover_accent' => 'text-rose-200',
            'cover_border' => 'border-rose-200/60',
            'cover_inner_border' => 'border-rose-200/30',
            'guest_box' => 'bg-white/15 border-rose-200/50 text-white',
            'open_btn' => 'bg-white text-[#7A233A] hover:bg-rose-50',
            'floating_btn' => 'bg-[#9D3C55] text-white border-rose-200/60',
            'lang_pill_wrap' => 'bg-white/95 border-rose-200',
            'lang_pill_active' => 'bg-[#9D3C55] text-white',
            'lang_pill_idle' => 'text-[#7A233A]',
            'card_bg' => 'bg-white',
            'card_border' => 'border-rose-200/90',
            'soft_box' => 'bg-[#FDF5F7] border-rose-200/70',
            'heading_text' => 'text-[#7A233A]',
            'accent_text' => 'text-[#B5546E]',
            'divider_line' => 'bg-rose-300',
            'timeline_line' => 'before:bg-rose-200',
            'timeline_dot' => 'bg-[#9D3C55] border-rose-200',
            'badge' => 'bg-rose-100 text-[#7A233A]',
            'primary_btn' => 'bg-[#9D3C55] hover:bg-[#7A233A] text-white border-[#9D3C55]',
            'input_style' => 'bg-white border-rose-200 text-stone-900 focus:border-[#9D3C55]',
        ],
    ])
@endsection
