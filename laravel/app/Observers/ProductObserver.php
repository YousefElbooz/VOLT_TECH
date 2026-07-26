<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\ActivityLog;
use App\Models\Notification;

class ProductObserver
{
    public function created(Product $product): void
    {
        ActivityLog::log('PRODUCT_CREATED', "Product '{$product->name}' created at \${$product->price}.");

        Notification::sendToRole('super_admin', 'model_changed', 'NEW PRODUCT CREATED', "Product '{$product->name}' has been added to the catalog.", [
            'product_id' => $product->id,
            'action' => 'created',
        ]);

        Notification::sendToRole('moderator', 'model_changed', 'NEW PRODUCT CREATED', "Product '{$product->name}' has been added. Review required.", [
            'product_id' => $product->id,
            'action' => 'created',
        ]);

        Notification::sendToRole('head_moderator', 'model_changed', 'NEW PRODUCT CREATED', "Product '{$product->name}' has been added to the catalog.", [
            'product_id' => $product->id,
            'action' => 'created',
        ]);
    }

    public function updated(Product $product): void
    {
        $changes = $product->getChanges();
        $changedFields = implode(', ', array_keys($changes));

        ActivityLog::log('PRODUCT_UPDATED', "Product '{$product->name}' updated. Fields: {$changedFields}.");

        Notification::sendToRole('super_admin', 'model_changed', 'PRODUCT UPDATED', "Product '{$product->name}' was modified. Changed: {$changedFields}.", [
            'product_id' => $product->id,
            'action' => 'updated',
            'changes' => $changedFields,
        ]);
    }

    public function deleted(Product $product): void
    {
        ActivityLog::log('PRODUCT_DELETED', "Product '{$product->name}' deleted from catalog.");

        Notification::sendToRole('super_admin', 'model_changed', 'PRODUCT DELETED', "Product '{$product->name}' has been permanently removed.", [
            'product_id' => $product->id,
            'action' => 'deleted',
        ]);

        Notification::sendToRole('moderator', 'model_changed', 'PRODUCT DELETED', "Product '{$product->name}' was deleted.", [
            'product_id' => $product->id,
            'action' => 'deleted',
        ]);
    }
}
