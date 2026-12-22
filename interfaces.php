<?php

interface LeadInterface
{
    public function lead(): string;
}

interface ApplicationCreatorInterface
{
    public function createApplication(): string;
}

interface WebinarSpeakerInterface
{
    public function holdWebinar(): string;
}
