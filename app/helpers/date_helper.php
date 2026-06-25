<?php

function tanggal_id(?string $date): string
{
    if (!$date) return '-';
    return date('d/m/Y', strtotime($date));
}
