@extends('layouts.app')

@section('title', $event->title_km . ' • ' . $event->groom_name . ' & ' . $event->bride_name)

@section('content')
    @include('invitations.partials.invitation-core', [
        'theme' => [
            'outer_bg' => 'bg-stone-900',
            'frame_bg' => 'bg-[#FCF7EE]',
            'frame_text' => 'text-[#3F161D]',
            'cover_bg' => 'bg-gradient-to-b from-[#6B0F1A] via-[#7E1623] to-[#4A0912]',
            'cover_text' => 'text-amber-50',
            'cover_title' => 'text-[#F9E39E]',
            'cover_accent' => 'text-amber-300',
            'cover_border' => 'border-amber-400/60',
            'cover_inner_border' => 'border-amber-300/30',
            'guest_box' => 'bg-black/25 border-amber-300/50 text-white',
            'open_btn' => 'khmer-gold-gradient text-[#4A0912]',
            'floating_btn' => 'bg-[#6B0F1A] text-amber-200 border-amber-400/60',
            'lang_pill_wrap' => 'bg-[#6B0F1A]/90 border-amber-400/60',
            'lang_pill_active' => 'bg-amber-300 text-[#4A0912]',
            'lang_pill_idle' => 'text-amber-100',
            'card_bg' => 'bg-white',
            'card_border' => 'border-amber-300/60',
            'soft_box' => 'bg-[#FDF8EE] border-amber-200/70',
            'heading_text' => 'text-[#6B0F1A]',
            'accent_text' => 'text-[#9A6B16]',
            'divider_line' => 'bg-amber-400/70',
            'timeline_line' => 'before:bg-amber-300',
            'timeline_dot' => 'bg-[#6B0F1A] border-amber-300',
            'badge' => 'bg-amber-100 text-[#6B0F1A]',
            'primary_btn' => 'bg-[#6B0F1A] hover:bg-[#520A13] text-amber-100 border-[#6B0F1A]',
            'input_style' => 'bg-white border-amber-300/80 text-stone-900 focus:border-[#6B0F1A]',
        ],
    ])
@endsection
