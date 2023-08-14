<?php

namespace App\Enums;

enum ReviewTypeEnum: string {
    case APPROVED = "approved";
    case REJECTED = "rejected";
    case PENDING = "pending";
}