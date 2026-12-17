@extends('layouts.app')

@section('title', $event->title_km . ' • ' . $event->groom_name . ' & ' . $event->bride_name)

@section('content')
    @include('invitations.partials.invitation-core', [
        'theme' => [
            'outer_bg' => 'bg-emerald-950',
            'frame_bg' => 'bg-[#F4F9F5]',
            'frame_text' => 'text-[#133829]',
            'cover_bg' => 'bg-gradient-to-b from-[#134E3A] via-[#19634A] to-[#0D3729]',
            'cover_text' => 'text-emerald-50',
            'cover_title' => 'text-[#F6E6B4]',
            'cover_accent' => 'text-emerald-200',
            'cover_border' => 'border-amber-300/50',
            'cover_inner_border' => 'border-emerald-200/30',
            'guest_box' => 'bg-white/10 border-emerald-200/40 text-white',
            'open_btn' => 'bg-white text-[#134E3A] hover:bg-emerald-50',
            'floating_btn' => 'bg-[#134E3A] text-amber-200 border-amber-300/50',
            'lang_pill_wrap' => 'bg-white/95 border-emerald-200',
            'lang_pill_active' => 'bg-[#134E3A] text-white',
            'lang_pill_idle' => 'text-[#134E3A]',
            'card_bg' => 'bg-white',
            'card_border' => 'border-emerald-200/80',
            'soft_box' => 'bg-[#F3FAF5] border-emerald-200/70',
            'heading_text' => 'text-[#134E3A]',
            'accent_text' => 'text-[#8C6A22]',
            'divider_line' => 'bg-emerald-400/60',
            'timeline_line' => 'before:bg-emerald-300',
            'timeline_dot' => 'bg-[#134E3A] border-amber-300',
            'badge' => 'bg-emerald-100 text-[#134E3A]',
            'primary_btn' => 'bg-[#134E3A] hover:bg-[#0D3729] text-white border-[#134E3A]',
            'input_style' => 'bg-white border-emerald-300/80 text-slate-900 focus:border-[#134E3A]',
        ],
    ])
@endsection
