<?php

namespace App\Repositories\Admin;

use App\Models\LandingPage;
use Exception;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Eloquent\BaseRepository;

class LandingPageRepository extends BaseRepository
{
    public function model()
    {
        return LandingPage::class;
    }

    public function index()
    {
        try {

            $content = LandingPage::pluck('content')?->first();
            return view('admin.landing.index', ['id' => $this->model->pluck('id')->first(), 'content' => $content]);
        } catch (Exception $e) {

            throw $e;
        }
    }

    public function update($request, $id)
    {
        DB::beginTransaction();

        try {
            $landingPage = $this->model->findOrFail($id);
            $requestData = $request->except(['_token', '_method']);
            $fields = [
                'header' => ['logo'],
                'home' => [
                    'sub_title' => ['image'],
                    'buttons' => ['btn_img'],
                    'main_img',
                    'top_img',
                    'bottom_img',
                ],
                'frameworks' => ['support_line_img'],
                'core_feature' => [
                    'design_assortment' => ['image', 'bg_img'],
                ],
                'footer' => ['logo'],
            ];

            foreach ($fields as $fKey => $field) {
                foreach ($field as $iKey => $images) {
                    if (is_array($images)) {
                        foreach ($images as $key => $img) {
                            if (is_array($img)) {
                                foreach ($img as $i) {
                                    $fieldPath = "{$fKey}.{$iKey}.{$key}.{$i}";
                                    if ($request->hasFile($fieldPath)) {
                                        $image = $landingPage->addMediaFromRequest($fieldPath)->toMediaCollection($key);
                                        $requestData[$fKey][$iKey][$key][$i] = $image->getUrl();
                                    } else {
                                        $requestData[$fKey][$iKey][$key][$i] = $landingPage->content[$fKey][$iKey][$key][$i] ?? null;
                                    }
                                }
                            } else {
                                $fieldPath = "{$fKey}.{$iKey}.{$img}";
                                if ($request->hasFile($fieldPath)) {
                                    $image = $landingPage->addMediaFromRequest($fieldPath)->toMediaCollection($iKey);
                                    $requestData[$fKey][$iKey][$img] = $image->getUrl();
                                } else {
                                    $requestData[$fKey][$iKey][$img] = $landingPage->content[$fKey][$iKey][$img] ?? null;
                                }
                            }
                        }
                    } else {
                        $fieldPath = "{$fKey}.{$images}";
                        if ($request->hasFile($fieldPath)) {
                            $image = $landingPage->addMediaFromRequest($fieldPath)->toMediaCollection($fKey);
                            $requestData[$fKey][$images] = $image->getUrl();
                        } else {
                            $requestData[$fKey][$images] = $landingPage->content[$fKey][$images] ?? null;
                        }
                    }
                }
            }

            //update dashboard banners images
            foreach ($request['home']['dashboard']['banners'] ?? [] as $index => $poster) {
                if ($request->hasFile("home.dashboard.banners.{$index}.image")) {
                    $image = $landingPage->addMediaFromRequest("home.dashboard.banners.{$index}.image")->toMediaCollection('dashboard');
                    $imageURL = $image->getUrl();
                    $requestData['home']['dashboard']['banners'][$index]['image'] = $imageURL;
                } else {
                    $requestData['home']['dashboard']['banners'][$index]['image'] = $landingPage->content['home']['dashboard']['banners'][$index]['image'] ?? null;
                }
            }

            //update application banners
            foreach ($request['application']['banners'] ?? [] as $index => $banner) {
                if ($request->hasFile("application.banners.{$index}.image")) {
                    $image = $landingPage->addMediaFromRequest("application.banners.{$index}.image")->toMediaCollection('application_poster');
                    $imageURL = $image->getUrl();
                    $requestData['application']['banners'][$index]['image'] = $imageURL;
                } else {
                    $requestData['application']['banners'][$index]['image'] = $landingPage->content['application']['banners'][$index]['image'] ?? null;
                }
            }

            //update frameworks banners
            foreach ($request['frameworks']['banners'] ?? [] as $index => $banner) {
                if ($request->hasFile("frameworks.banners.{$index}.image")) {
                    $image = $landingPage->addMediaFromRequest("frameworks.banners.{$index}.image")->toMediaCollection('frameworks_poster');
                    $imageURL = $image->getUrl();
                    $requestData['frameworks']['banners'][$index]['image'] = $imageURL;
                } else {
                    $requestData['frameworks']['banners'][$index]['image'] = $landingPage->content['frameworks']['banners'][$index]['image'] ?? null;
                }
            }

            //update sustomer support svg
            foreach ($request['frameworks']['customer_support'] ?? [] as $index => $banner) {
                if ($request->hasFile("frameworks.customer_support.{$index}.svg_img")) {
                    $image = $landingPage->addMediaFromRequest("frameworks.customer_support.{$index}.svg_img")->toMediaCollection('customer_support_svg');
                    $imageURL = $image->getUrl();
                    $requestData['frameworks']['customer_support'][$index]['svg_img'] = $imageURL;
                } else {
                    $requestData['frameworks']['customer_support'][$index]['svg_img'] = $landingPage->content['frameworks']['customer_support'][$index]['svg_img'] ?? null;
                }
            }

            //update core feature banners
            foreach ($request['core_feature']['banners'] ?? [] as $index => $banner) {
                if ($request->hasFile("core_feature.banners.{$index}.svg_icon")) {
                    $image = $landingPage->addMediaFromRequest("core_feature.banners.{$index}.svg_icon")->toMediaCollection('core_feature_banners');
                    $imageURL = $image->getUrl();
                    $requestData['core_feature']['banners'][$index]['svg_icon'] = $imageURL;
                } else {
                    $requestData['core_feature']['banners'][$index]['svg_icon'] = $landingPage->content['core_feature']['banners'][$index]['svg_icon'] ?? null;
                }
            }

            //update Design Assortment banners
            foreach ($request['core_feature']['design_assortment']['content'] ?? [] as $index => $banner) {
                if ($request->hasFile("core_feature.design_assortment.content.{$index}.image")) {
                    $image = $landingPage->addMediaFromRequest("core_feature.design_assortment.content.{$index}.image")->toMediaCollection('core_feature_design_assortment');
                    $imageURL = $image->getUrl();
                    $requestData['core_feature']['design_assortment']['content'][$index]['image'] = $imageURL;
                } else {
                    $requestData['core_feature']['design_assortment']['content'][$index]['image'] = $landingPage->content['core_feature']['design_assortment']['content'][$index]['image'] ?? null;
                }
            }
            // dd($requestData);
            $landingPage->update([
                'content' => $requestData,
            ]);

            DB::commit();
            return redirect()->route('admin.landing.index')->with('success', 'Landing Page Updated Successfully');

        } catch (Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage());
        }
    }
}
