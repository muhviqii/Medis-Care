<?php

namespace Tests\Feature;

use App\Support\StatusLabel;
use PHPUnit\Framework\TestCase;

class StatusLabelTest extends TestCase
{
    public function test_known_statuses_are_translated_and_unknown_statuses_are_readable(): void
    {
        $this->assertSame('Dilayani', StatusLabel::for('in_service'));
        $this->assertSame('Dibayar sebagian', StatusLabel::for('partial'));
        $this->assertSame('Status baru', StatusLabel::for('status_baru'));
        $this->assertSame('—', StatusLabel::for(null));
    }
}
