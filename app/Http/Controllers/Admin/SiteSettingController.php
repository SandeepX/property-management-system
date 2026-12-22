<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteSettingRequest;
use App\Services\SiteContentService;
use Session;

class SiteSettingController extends Controller
{
    public function __construct(protected SiteContentService $content) {}

    public function editSiteSetting()
    {
        $setting = $this->content->getSiteSetting();

        return view('admin.pages.site-setting.site_setting', compact('setting'));
    }

    public function updateSiteSetting(UpdateSiteSettingRequest $request)
    {
        $this->content->updateSiteSetting(
            $request->validated(),
            $request->file('site_logo'),
            $request->file('site_favicon')
        );

        Session::flash('success', 'Site Setting Has Been Updated');

        return redirect()->back();
    }
}
