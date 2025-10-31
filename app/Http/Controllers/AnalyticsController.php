<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Client;
use Google\Service\AnalyticsData;
use Google\Service\AnalyticsData\RunRealtimeReportRequest;
use Google\Service\AnalyticsData\RunReportRequest;
use Google\Service\AnalyticsData\Metric;
use Google\Service\AnalyticsData\Dimension;
use Google\Service\AnalyticsData\DateRange;
use Google\Service\AnalyticsData\OrderBy;

class AnalyticsController extends Controller
{
    public function dashboard()
    {
        try {
            // Google Client initialize
            $client = new Client();
            $client->setAuthConfig(storage_path('app/analytics/service-account-credentials.json'));
            $client->addScope('https://www.googleapis.com/auth/analytics.readonly');
            
            // Analytics Data Service
            $analyticsData = new AnalyticsData($client);
            
            // Property ID
            $propertyId = 'properties/' . config('analytics.property_id');
            
            // === ACTIVE USERS REQUEST (Real-time) ===
            $activeUsersRequest = new RunRealtimeReportRequest();
            $activeUsersRequest->setMetrics([
                new Metric(['name' => 'activeUsers'])
            ]);
            
            $activeUsersResponse = $analyticsData->properties->runRealtimeReport($propertyId, $activeUsersRequest);
            
            // Active users extract karo
            $activeUsers = 0;
            $activeUsersRows = $activeUsersResponse->getRows();
            
            if (!empty($activeUsersRows)) {
                $metricValues = $activeUsersRows[0]->getMetricValues();
                if (!empty($metricValues)) {
                    $activeUsers = (int) $metricValues[0]->getValue();
                }
            }

            // === REAL-TIME ACTIVE USERS BY LOCATION ===
            $activeUsersLocationRequest = new RunRealtimeReportRequest();
            $activeUsersLocationRequest->setDimensions([
                new Dimension(['name' => 'country']),
                new Dimension(['name' => 'city']),
                new Dimension(['name' => 'deviceCategory'])
            ]);
            $activeUsersLocationRequest->setMetrics([
                new Metric(['name' => 'activeUsers'])
            ]);
            $activeUsersLocationRequest->setLimit(5);

            $activeUsersLocationResponse = $analyticsData->properties->runRealtimeReport($propertyId, $activeUsersLocationRequest);

            // Active users location data extract karo
            $activeUsersData = [];
            $activeUsersLocationRows = $activeUsersLocationResponse->getRows();

            if (!empty($activeUsersLocationRows)) {
                foreach ($activeUsersLocationRows as $row) {
                    $dimensionValues = $row->getDimensionValues();
                    $metricValues = $row->getMetricValues();
                    
                    $country = $dimensionValues[0]->getValue() ?: '(not set)';
                    $city = $dimensionValues[1]->getValue() ?: '(not set)';
                    $device = $dimensionValues[2]->getValue() ?: '(not set)';
                    $users = (int) $metricValues[0]->getValue();
                    
                    $activeUsersData[] = [
                        'country' => $country,
                        'city' => $city,
                        'device' => $device,
                        'users' => $users
                    ];
                }
            }

            // === PAGE VIEWS BY PAGE TITLE (Standard Reporting API) ===
            $pageViewsRequest = new RunReportRequest();
            $pageViewsRequest->setDimensions([
                new Dimension(['name' => 'pageTitle']),
                new Dimension(['name' => 'pageLocation'])
            ]);
            $pageViewsRequest->setMetrics([
                new Metric(['name' => 'screenPageViews'])
            ]);
            $pageViewsRequest->setDateRanges([
                new DateRange([
                    'start_date' => '7daysAgo',
                    'end_date' => 'today'
                ])
            ]);
            $pageViewsRequest->setLimit(10);
            
            // Correct OrderBy syntax
            $pageViewsRequest->setOrderBys([
                new OrderBy([
                    'metric' => [
                        'metric_name' => 'screenPageViews'
                    ],
                    'desc' => true
                ])
            ]);

            $pageViewsResponse = $analyticsData->properties->runReport($propertyId, $pageViewsRequest);

            // Page views data extract karo aur duplicates remove karo
            $pageViewsData = [];
            $pageViewsRows = $pageViewsResponse->getRows();
            $uniquePages = [];

            if (!empty($pageViewsRows)) {
                foreach ($pageViewsRows as $row) {
                    $dimensionValues = $row->getDimensionValues();
                    $metricValues = $row->getMetricValues();
                    
                    $pageTitle = $dimensionValues[0]->getValue() ?: '(not set)';
                    $pageLocation = $dimensionValues[1]->getValue() ?: '(not set)';
                    $views = (int) $metricValues[0]->getValue();
                    
                    // Sirf page title show karo, URL hide karo
                    $pageViewsData[] = [
                        'page_title' => $pageTitle,
                        'views' => $views
                    ];
                }
                
                // Duplicates combine karo
                $combinedData = [];
                foreach ($pageViewsData as $item) {
                    $title = $item['page_title'];
                    if (isset($combinedData[$title])) {
                        $combinedData[$title]['views'] += $item['views'];
                    } else {
                        $combinedData[$title] = $item;
                    }
                }
                
                // Array mein convert karo aur sort karo
                $pageViewsData = array_values($combinedData);
                usort($pageViewsData, function($a, $b) {
                    return $b['views'] - $a['views'];
                });
                
                // Top 5 pages
                $pageViewsData = array_slice($pageViewsData, 0, 5);
            }

            return view('analytics.dashboard', [
                'activeUsers' => $activeUsers,
                'activeUsersData' => $activeUsersData,
                'pageViewsData' => $pageViewsData,
                'timestamp' => now()->format('H:i:s'),
                'status' => 'success',
                'propertyId' => config('analytics.property_id')
            ]);
            
        } catch (\Exception $e) {
            // Detailed error logging
            \Log::error('=== Google Analytics Error ===');
            \Log::error('Message: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            \Log::error('Property ID: ' . config('analytics.property_id'));
            
            return view('analytics.dashboard', [
                'activeUsers' => 0,
                'activeUsersData' => [],
                'pageViewsData' => [],
                'error' => $e->getMessage(),
                'timestamp' => now()->format('H:i:s'),
                'status' => 'error',
                'propertyId' => config('analytics.property_id'),
                'debug' => [
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ]
            ]);
        }
    }
}