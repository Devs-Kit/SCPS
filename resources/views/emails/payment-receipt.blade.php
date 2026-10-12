<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #374151; line-height: 1.6; background-color: #f9fafb; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .header { background: linear-gradient(135deg, #991b1b, #dc2626); color: #ffffff; padding: 30px 20px; text-align: center; }
        .header h2 { margin: 0; font-size: 24px; font-weight: 800; }
        .header p { margin: 5px 0 0; opacity: 0.9; font-size: 14px; }
        .content { padding: 30px; }
        .greeting { font-size: 16px; margin-bottom: 20px; }
        .details { background: #f3f4f6; border-radius: 8px; padding: 20px; margin: 20px 0; }
        .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #e5e7eb; }
        .detail-row:last-child { border-bottom: none; }
        .detail-label { font-weight: 600; color: #6b7280; }
        .detail-value { font-weight: 600; color: #111827; }
        .total-row { background: #fef3c7; border-radius: 6px; padding: 15px; margin-top: 15px; }
        .total-label { color: #92400e; font-weight: 700; }
        .total-value { color: #991b1b; font-size: 1.2em; font-weight: 800; }
        .footer { text-align: center; padding: 20px; background: #f9fafb; color: #9ca3af; font-size: 12px; border-top: 1px solid #e5e7eb; }
        .status-badge { display: inline-block; padding: 4px 12px; border-radius: 99px; font-size: 12px; font-weight: 700; text-transform: uppercase; }
        .status-completed { background: #d1fae5; color: #065f46; }
        .status-pending { background: #fef3c7; color: #92400e; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Payment Receipt</h2>
            <p>School Contribution Payment System</p>
        </div>
        
        <div class="content">
            <p class="greeting">Dear <strong>{{ $transaction->user->name }}</strong>,</p>
            <p>Thank you for your payment. This email serves as your official receipt for the transaction detailed below.</p>
            
            <div class="details">
                <div class="detail-row">
                    <span class="detail-label">Transaction ID:</span>
                    <span class="detail-value">#{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date & Time:</span>
                    <span class="detail-value">{{ $transaction->created_at->format('F d, Y h:i A') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Description:</span>
                    <span class="detail-value">{{ $transaction->event->title ?? $transaction->description ?? 'General Payment' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Tokens Deducted:</span>
                    <span class="detail-value">{{ number_format($transaction->tokens_amount ?? 0, 0) }} TKN</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Payment Status:</span>
                    <span class="status-badge {{ $transaction->status === 'completed' ? 'status-completed' : 'status-pending' }}">
                        {{ ucfirst($transaction->status) }}
                    </span>
                </div>
                
                <div class="detail-row total-row">
                    <span class="total-label">Total Amount Paid:</span>
                    <span class="total-value">₱{{ number_format($transaction->peso_amount, 2) }}</span>
                </div>
            </div>
            
            <p style="font-size: 14px; color: #6b7280;">If you have any questions regarding this transaction, please contact the school administration or reply to this email.</p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} School Contribution Payment System. All rights reserved.</p>
            <p>This is an automated message, please do not reply directly to this email.</p>
        </div>
    </div>
</body>
</html>