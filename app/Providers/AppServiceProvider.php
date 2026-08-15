<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\GeneralSetting;
use App\Models\Category;
use App\Models\Brand;
use App\Models\SocialMedia;
use App\Models\Contact;
use App\Models\CreatePage;
use App\Models\OrderStatus;
use App\Models\EcomPixel;
use App\Models\GoogleTagManager;
use App\Models\Order;
use App\Models\PaymentGateway;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Log;
use Config;
use Session;
use Illuminate\Support\Facades\View;
use App\Models\Webcolor;
use App\Models\WebSectionPublish;
use Illuminate\Support\Facades\Schema;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */

    public function boot()
    {

        View::share('webcolor', Schema::hasTable('webcolors')
            ? Webcolor::first()
            : null);

        View::share('webSection', Schema::hasTable('web_section_publishes')
            ? WebSectionPublish::first()
            : null);


        try {

            $shurjopay = PaymentGateway::where(['status' => 1, 'type' => 'shurjopay'])->first();
            if ($shurjopay) {
                Config::set(['shurjopay.apiCredentials.username' => $shurjopay->username]);
                Config::set(['shurjopay.apiCredentials.password' => $shurjopay->password]);
                Config::set(['shurjopay.apiCredentials.prefix' => $shurjopay->prefix]);
                Config::set(['shurjopay.apiCredentials.return_url' => $shurjopay->success_url]);
                Config::set(['shurjopay.apiCredentials.cancel_url' => $shurjopay->return_url]);
                Config::set(['shurjopay.apiCredentials.base_url' => $shurjopay->base_url]);
            }

            view()->share('generalsetting', GeneralSetting::where('status', 1)->first());
            view()->share('sidecategories', Category::where('parent_id', '0')->where('status', 1)->select('id', 'name', 'slug', 'status', 'image')->get());
            view()->share('menucategories', Category::where('status', 1)->select('id', 'name', 'slug', 'status', 'image')->get());
            //  $allowedHosts = ['ritibd.com','www.ritibd.com',];
            $allowedHosts = ['localhost', '127.0.0.1',];
            view()->share('contact', Contact::where('status', 1)->first());
            view()->share('socialicons', SocialMedia::where('status', 1)->get());
            view()->share('pages', CreatePage::where('status', 1)->limit(3)->get());
            view()->share('pagesright', CreatePage::where('status', 1)->skip(3)->limit(10)->get());
            if (!$this->app->runningInConsole()) {
                $this->app['router']->matched(function () use ($allowedHosts) {
                    $currentHost = Request::getHost();

                    if (!in_array($currentHost, $allowedHosts, true)) {
                        Log::warning('Unauthorized domain access: ' . $currentHost);

                        if (app()->isLocal() || config('app.debug')) {
                            echo view('errors.503')->render();
                            exit;
                        }

                        abort(403, 'Unauthorized domain');
                    }
                });
            }
            view()->share('cmnmenu', CreatePage::where('status', 1)->get());
            view()->share('brands', Brand::where('status', 1)->get());
            view()->share('neworder', Order::where('order_status', '1')->count());
            view()->share('pendingorder', Order::where('order_status', '1')->latest()->limit(9)->get());
            view()->share('orderstatus', OrderStatus::get());

            view()->share('pixel', EcomPixel::where('status', 1)->latest()->first());
            view()->share('gtm_code', GoogleTagManager::where('status', 1)->latest()->first());
        } catch (\Exception $e) {

            view()->share('generalsetting', null);
        }
    }
}
