<?php

namespace App\Services;

/**
 * Client for the MHSanaei/3X-UI panel API.
 *
 * Sanaei uses the same session-based inbound/client API as the existing XUI
 * integration. This class gives it an explicit provider name and adds the
 * missing client deletion operation.
 */
class SanaeiService extends XUIService
{
    public function deleteClient(int $inboundId, string $clientId): array
    {
        if (!$this->login()) {
            return ['success' => false, 'msg' => 'Authentication failed.'];
        }

        try {
            $url = $this->baseUrl . $this->basePath . "/panel/api/inbounds/{$inboundId}/delClient/{$clientId}";
            $response = $this->getClient()->post($url);
            $data = $response->json();

            return is_array($data)
                ? $data
                : ['success' => false, 'msg' => 'Invalid response from Sanaei panel.'];
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Sanaei deleteClient failed', [
                'inbound_id' => $inboundId,
                'client_id' => $clientId,
                'error' => $e->getMessage(),
            ]);

            return ['success' => false, 'msg' => $e->getMessage()];
        }
    }
}
