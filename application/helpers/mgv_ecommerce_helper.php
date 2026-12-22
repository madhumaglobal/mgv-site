<?php
/**
 * MGV Site is a website CMS. Store, cart, checkout, orders, and payment
 * flows belong to the separate ecommerce product.
 */

function mgv_ecommerce_content_type($content_type_key)
{
	return strtoupper((string) $content_type_key) === 'PRODUCTS';
}

function mgv_ecommerce_payment_app($application_key)
{
	$key = strtolower((string) $application_key);
	$keys = array(
		'paypal', 'payumoney', 'razorpay', 'ccavenue', 'stripe',
		'instamojo', 'citruspay', 'app-paypal', 'app-payumoney',
		'app-razorpay', 'app-ccavenue', 'app-stripe', 'app-instamojo',
		'app-citruspay',
	);
	return in_array($key, $keys, TRUE);
}

function mgv_ecommerce_path_blocked($path)
{
	$path = '/'.trim(strtolower((string) $path), '/');
	if ($path === '/')
	{
		return FALSE;
	}

	$rest = $path;
	if (function_exists('mgv_strip_lang'))
	{
		list($lang, $stripped) = mgv_strip_lang($path);
		if ($stripped !== '')
		{
			$rest = '/'.$stripped;
		}
	}

	$exact = array(
		'/cart', '/checkout', '/my-order', '/tracking-info',
		'/product', '/products',
		'/paypal', '/payumoney', '/razorpay', '/ccavenue', '/stripe',
		'/instamojo', '/citruspay',
	);
	if (in_array($rest, $exact, TRUE) || in_array($path, $exact, TRUE))
	{
		return TRUE;
	}

	$prefixes = array(
		'/cart/', '/checkout/', '/order/', '/orders/',
		'/paypal/', '/payumoney/', '/razorpay/', '/ccavenue/', '/stripe/',
		'/instamojo/', '/citruspay/',
		'/web/cart', '/web/checkout',
		'/product/', '/setting/taxes', '/setting/tax/',
		'/billing/',
	);
	foreach ($prefixes as $prefix)
	{
		if (strpos($rest, $prefix) === 0 || strpos($path, $prefix) === 0)
		{
			return TRUE;
		}
	}

	$needles = array(
		'/ecommerce/',
		'ecommerce_settings',
		'ecommerce-settings',
		'/cms/products',
		'/admin/products',
		'/products/',
		'/taxonomy/products',
		'/taxonomy-list/products',
		'create-cart-page-data',
		'create-checkout-page-data',
		'create-watchlist-page-data',
		'/coupon',
		'/watchlist',
		'add-to-cart',
		'add_to_cart',
	);
	foreach ($needles as $needle)
	{
		if (strpos($path, $needle) !== FALSE || strpos($rest, $needle) !== FALSE)
		{
			return TRUE;
		}
	}

	if (preg_match('#/(?:application|applications)/(?:setting/|configure/|install/)?(paypal|payumoney|razorpay|ccavenue|stripe|instamojo|citruspay)(?:/|$)#', $path))
	{
		return TRUE;
	}

	return FALSE;
}

function mgv_block_ecommerce_request()
{
	$paths = array();
	if ( ! empty($_SERVER['MGV_PUBLIC_URI']))
	{
		$paths[] = parse_url($_SERVER['MGV_PUBLIC_URI'], PHP_URL_PATH);
	}
	if ( ! empty($_SERVER['REQUEST_URI']))
	{
		$paths[] = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
	}

	foreach ($paths as $path)
	{
		if ($path && mgv_ecommerce_path_blocked($path))
		{
			http_response_code(404);
			header('Content-Type: text/html; charset=UTF-8');
			echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Page not found</title></head><body style="font-family:sans-serif;text-align:center;padding:80px 20px;"><h1>Page not found</h1><p>This page is not available.</p><p><a href="/">Back to home</a></p></body></html>';
			exit;
		}
	}
}
