@extends('layouts.app')

@section('title', $event->title_km . ' • ' . $event->groom_name . ' & ' . $event->bride_name)

@section('content')
    @include('invitations.partials.invitation-core', [
        'theme' => [
            'emblem' => '👑',
            'outer_bg' => 'bg-slate-950',
            'frame_bg' => 'bg-[#F3F7FC]',
            'frame_text' => 'text-[#0F2342]',
            'cover_bg' => 'bg-gradient-to-b from-[#0B1D3A] via-[#122D59] to-[#08152B]',
            'cover_text' => 'text-blue-50',
            'cover_title' => 'text-[#F9E6A7]',
            'cover_accent' => 'text-[#E2C066]',
            'cover_border' => 'border-[#E2C066]/60',
            'cover_inner_border' => 'border-blue-200/30',
            'guest_box' => 'bg-white/10 border-[#E2C066]/50 text-white',
            'open_btn' => 'khmer-gold-gradient text-[#0B1D3A]',
            'floating_btn' => 'bg-[#0F2952] text-[#F9E6A7] border-[#E2C066]/60',
            'lang_pill_wrap' => 'bg-[#0F2952]/95 border-[#E2C066]/60',
            'lang_pill_active' => 'bg-[#E2C066] text-[#0B1D3A]',
            'lang_pill_idle' => 'text-blue-100',
            'card_bg' => 'bg-white',
            'card_border' => 'border-blue-200/80',
            'soft_box' => 'bg-[#F4F8FD] border-blue-200/70',
            'heading_text' => 'text-[#0F2952]',
            'accent_text' => 'text-[#9C7824]',
            'divider_line' => 'bg-[#E2C066]/70',
            'timeline_line' => 'before:bg-blue-200',
            'timeline_dot' => 'bg-[#0F2952] border-[#E2C066]',
            'badge' => 'bg-blue-100 text-[#0F2952]',
            'primary_btn' => 'bg-[#0F2952] hover:bg-[#091A36] text-[#F9E6A7] border-[#0F2952]',
            'input_style' => 'bg-white border-blue-200 text-slate-900 focus:border-[#0F2952]',
        ],
    ])
@endsection
