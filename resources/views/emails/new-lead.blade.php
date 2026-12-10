<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая заявка с сайта PCC Navigator</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1e293b; line-height: 1.6;">
    <h2 style="color: #0f172a;">Новая заявка с сайта PCC Navigator</h2>
    <p><strong>Направление:</strong> {{ $lead->type === 'stm' ? 'Контрактное производство (СТМ)' : 'Оптовые поставки (B2B)' }}</p>
    <p><strong>Контактное лицо:</strong> {{ $lead->name }}</p>
    @if($lead->company)
        <p><strong>Организация:</strong> {{ $lead->company }}</p>
    @endif
    <p><strong>Телефон:</strong> <a href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a></p>
    @if($lead->email)
        <p><strong>Email:</strong> <a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></p>
    @endif
    @if($lead->message)
        <p><strong>Комментарий / детали:</strong><br>{!! nl2br(e($lead->message)) !!}</p>
    @endif
    <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">
    <p style="font-size: 12px; color: #64748b;">Заявка также сохранена в панели управления сайтом.</p>
</body>
</html>
