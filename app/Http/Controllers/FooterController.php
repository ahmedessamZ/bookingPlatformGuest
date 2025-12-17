<?php

namespace App\Http\Controllers;

use App\Enum\SeoTypes;
use App\Enum\FaqTypes;
use App\Models\Configuration;
use App\Repositories\Interfaces\FaqRepositoryInterface;
use App\Repositories\Interfaces\SeoRepositoryInterface;
use App\Models\AboutUs;
use App\Models\Partner;

class FooterController extends BaseController
{
    public function __construct(
        public FaqRepositoryInterface $faq_repository,
        public SeoRepositoryInterface $seo_repository
    ) {
        parent::__construct();
    }

    public function termsOfUse()
    {
        $terms = $this->faq_repository->getBySlug(FaqTypes::TERM->value);
        $seo = $this->seo_repository->getSeoData(SeoTypes::TERMS->value);

        return $this->view('pages.footer.terms-of-use', [
            'terms' => $terms,
            'seo'   => $seo,
        ]);
    }

    public function privacyPolicy()
    {
        $privacy = $this->faq_repository->getBySlug(FaqTypes::PRIVACY->value);
        $seo = $this->seo_repository->getSeoData(SeoTypes::POLICY->value);

        return $this->view('pages.footer.privacy-policy', [
            'privacy' => $privacy,
            'seo'   => $seo,
        ]);
    }

    public function faq()
    {
        $faq_general =  $this->faq_repository->getFaqData();
        $seo = $this->seo_repository->getSeoData(SeoTypes::FAQ->value);

        return $this->view('pages.footer.faq', [
            'faq_general' => $faq_general,
            'seo'       => $seo,
        ]);
    }

    public function contactUs()
    {
        $address = Configuration::get('contact_address');
        $email = Configuration::get('contact_email');
        $number = Configuration::get('contact_number');
        $seo = $this->seo_repository->getSeoData(SeoTypes::CONTACT->value);
        return $this->view('pages.footer.contact-us', [
            'address'   => $address,
            'email'   => $email,
            'number'   => $number,
            'seo'   => $seo,
        ]);
    }

    public function aboutUs()
    {
        $abouts = AboutUs::active()->limit(5)->orderBy('sort','asc');
        $latest = $abouts->count() > 0 ? AboutUs::active()->latest()->first() : null;
        if(!empty($latest)) {
            $abouts->where('id', '!=', $latest->id);
        }
        $partners = Partner::active()->get();
        $seo = $this->seo_repository->getSeoData(SeoTypes::ABOUTUS->value);

        return $this->view('pages.footer.about-us', [
            'abouts'    => $abouts->get(),
            'latest'    => $latest,
            'partners'  => $partners,
            'seo'   => $seo,
        ]);
    }
}

