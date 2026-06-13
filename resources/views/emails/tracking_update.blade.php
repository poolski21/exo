<div style="font-family: Arial, sans-serif; line-height:1.4; color:#111">
  <h2>Mise à jour de suivi pour votre commande {{ $order->reference ?? $order->transaction_id }}</h2>

  <p>Bonjour {{ $order->user->prenom ?? 'client' }},</p>

  <p>Une nouvelle mise à jour a été ajoutée au suivi de votre commande :</p>

  <ul>
    <li><strong>Statut :</strong> {{ $tracking->status }}</li>
    <li><strong>Localisation :</strong> {{ $tracking->location ?? '—' }}</li>
    @if($tracking->note)
      <li><strong>Note :</strong> {{ $tracking->note }}</li>
    @endif
    <li><strong>Date :</strong> {{ $tracking->created_at->format('d/m/Y H:i') }}</li>
  </ul>

  <p>Pour consulter l'historique complet du suivi, rendez-vous sur : <a href="{{ url('/suivi?ref=' . ($order->reference ?? $order->transaction_id)) }}">Suivi de mon colis</a>.</p>

  <p>Merci pour votre confiance,</p>
  <p>L'équipe</p>
</div>
