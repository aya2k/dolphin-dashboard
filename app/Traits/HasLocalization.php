<?php

namespace App\Traits;
trait HasLocalization
{

    public function getNameAttribute()
    {
        return $this->{'name_' . app()->getLocale()};
    }

    public function getTitleAttribute()
    {
        return $this->{'title_' . app()->getLocale()};
    }

    public function getDescriptionAttribute()
    {
        return $this->{'description_' . app()->getLocale()};
    }

    public function getQuestionAttribute()
    {
        return $this->{'question_' . app()->getLocale()};
    }
    public function getAnswerAttribute()
    {
        return $this->{'answer_' . app()->getLocale()};
    }

    public function getcontentAttribute()
    {
        return $this->{'content_' . app()->getLocale()};
    }

    public function getfeaturesAttribute()
    {
        return $this->{'features_' . app()->getLocale()};
    }
    
    public function getsitesAttribute()
    {
        return $this->{'site_' . app()->getLocale()};
    }
     public function getaddressesAttribute()
    {
        return $this->{'address_' . app()->getLocale()};
    }
     public function getreviewsAttribute()
    {
        return $this->{'review_' . app()->getLocale()};
    }

}