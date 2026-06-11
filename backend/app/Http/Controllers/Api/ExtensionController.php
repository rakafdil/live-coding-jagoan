<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Extension;
use Illuminate\Http\Request;

class ExtensionController extends Controller
{
    public function index(Extension $extension)
    {
        $extension = $extension->get();
        $config = [
            "SEARCH_DOMAIN_BANNER_TOP_DEKSTOP" => "",
            "SEARCH_DOMAIN_BANNER_TOP_MOBILE" => "",
            "SEARCH_DOMAIN_BANNER_TOP_DESKTOP_LINK" => "#",
            "SEARCH_DOMAIN_BANNER_TOP_MOBILE_LINK" => "#",
            "SEARCH_DOMAIN_LIMIT_SHOW_DOMAIN" => "15",
            "SEARCH_DOMAIN_SPOTLIGHT" => [
                ".id",
                ".com",
                ".co.id",
                ".my.id",
                ".biz.id",
                ".sch.id",
                ".net"
            ]
        ];
        $data = [
            'config' => $config,
            'categories' =>
                [
                    "Popular",
                    "Novelty",
                    "Other",
                    "Technology",
                    "Shopping",
                    "Food and Drink",
                    "Business",
                    "Services",
                    "Arts and Entertainment",
                    "Education",
                    "Leisure and Recreation",
                    "Geographic",
                    "Real Estate",
                    "Sports"
                ],
            'extensions' => $extension
        ];
        return response()->json([
            "code" => 200,
            "success" => true,
            "message" => "Get domain extensions success",
            'data' => $data
        ], 200);
    }

    public function search(Request $request)
    {
        $query = $request->q;

        return Extension::query()
            ->when($query, function ($q) use ($query) {
                $q->where(
                    'extension',
                    'like',
                    "%{$query}%"
                );
            })
            ->limit(10)
            ->get();
    }

    public function whois(Request $request)
    {
        $domain = [
            'domain' => $request->domain
        ];
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://dev-whois.jagoanhosting.com/api/v2/whois',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($domain),
            CURLOPT_HTTPHEADER => array(
                'X-WHOIS-AUTH: RMD5fgD2JH8XhCIJ',
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return $response;
    }
}