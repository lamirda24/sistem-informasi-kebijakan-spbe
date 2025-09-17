<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class File extends Model
{
  use HasFactory;

  protected $table = 'files';

  protected $fillable = [
    'name',
    'description',
    'file_path',
    'file_size',
    'file_type',
    'original_filename',
    'category_id',
    'uploaded_by',
    'is_visible',
    'download_count',
  ];

  protected $casts = [
    'file_size'     => 'integer',
    'is_visible'    => 'boolean',
    'download_count' => 'integer',
  ];

  /** Kategori file */
  public function category(): BelongsTo
  {
    return $this->belongsTo(Category::class, 'category_id');
  }

  /** User pengupload */
  public function uploader(): BelongsTo
  {
    return $this->belongsTo(User::class, 'uploaded_by');
  }

  /** Tag milik file */
  public function tags(): BelongsToMany
  {
    // Pivot: file_tags (tanpa timestamps)
    return $this->belongsToMany(Tag::class, 'file_tags', 'file_id', 'tag_id');
  }

  /** Log unduhan */
  public function downloadLogs(): HasMany
  {
    return $this->hasMany(DownloadLog::class, 'file_id');
  }

  /** Aksesori opsional: ukuran file human readable */
  public function getSizeHumanAttribute(): string
  {
    $size = (int) $this->file_size;
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    for ($i = 0; $size >= 1024 && $i < count($units) - 1; $i++) $size /= 1024;
    return sprintf('%s %s', round($size, 2), $units[$i]);
  }

  /** Helper opsional untuk mencatat download + increment counter */
  public function recordDownload(?string $ip = null, ?string $ua = null): void
  {
    $this->downloadLogs()->create([
      'ip_address'   => $ip,
      'user_agent'   => $ua,
    ]);
    $this->increment('download_count');
  }
}
