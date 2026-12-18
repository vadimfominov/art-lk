<?php
/*
Template Name: Проверка подлинности ПЭП
*/

get_header();

$raw_op   = $_POST['op'] ?? $_GET['op'] ?? '';
$op_id    = strtoupper(trim(sanitize_text_field((string)$raw_op)));
$op_valid = ($op_id !== '' && (bool)preg_match('/^SIG-[A-F0-9]{8}$/', $op_id));

$record          = null;
$file_check_done = false;
$file_is_valid   = false;
$file_error      = '';
$uploaded_hash   = '';
$has_uploaded    = ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['verify_pdf']) && $_FILES['verify_pdf']['error'] !== UPLOAD_ERR_NO_FILE);

// 1. Сначала проверяем загруженный файл (если он передан)
if ($has_uploaded) {
	if ($_FILES['verify_pdf']['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($_FILES['verify_pdf']['tmp_name'])) {
		$file_error = 'Не удалось прочитать загруженный файл. Попробуйте ещё раз.';
	} else {
		$ext = strtolower(pathinfo($_FILES['verify_pdf']['name'], PATHINFO_EXTENSION));
		if ($ext !== 'pdf') {
			$file_error = 'Для проверки поддерживаются только файлы в формате PDF.';
		} else {
			$uploaded_hash   = hash_file('sha256', $_FILES['verify_pdf']['tmp_name']);
			$file_check_done = true;

			// Ищем ID операции по хешу загруженного файла
			$found_op_by_hash = get_option("pep_hash_{$uploaded_hash}", '');

			if ($found_op_by_hash !== '') {
				// Если пользователь ввёл другой ID вручную — фиксируем несовпадение
				if ($op_id !== '' && $op_id !== $found_op_by_hash) {
					$file_is_valid = false;
				} else {
					$op_id         = $found_op_by_hash;
					$op_valid      = true;
					$file_is_valid = true;
				}
			}
		}
	}
}

// 2. Загружаем карточку операции из реестра
if ($op_valid) {
	$saved = get_option("pep_verify_{$op_id}", null);
	if (is_array($saved) && !empty($saved['operation_id'])) {
		$record = $saved;

		// Дополнительная сверка, если был загружен файл
		if ($file_check_done) {
			$expected_signed = (string)($record['signed_pdf_hash'] ?? '');
			$expected_source = (string)($record['source_pdf_hash'] ?? '');
			$file_is_valid   = (
				($expected_signed !== '' && hash_equals($expected_signed, $uploaded_hash)) ||
				($expected_source !== '' && hash_equals($expected_source, $uploaded_hash))
			);
		}
	}
}

$submitted = ($_SERVER['REQUEST_METHOD'] === 'POST') || ($op_id !== '');
?>


<main class="verify-page">
	<div class="verify-container">

		<div class="verify-header">
			<span class="verify-badge">Реестр простой электронной подписи · 63-ФЗ</span>
			<h1>Проверка подлинности документа</h1>
			<p>Введите ID операции с листа подписания или отсканируйте QR-код на документе, чтобы проверить статус подписи и целостность PDF-файла.</p>
		</div>

		<!-- Форма поиска по ID операции и загрузки PDF -->
		<form method="POST" enctype="multipart/form-data" class="verify-card verify-form">
			<div class="verify-field">
				<label for="verify-op-input">ID операции подписания</label>
				<div class="verify-input-row">
					<input
						type="text"
						id="verify-op-input"
						name="op"
						value="<?php echo esc_attr($op_id); ?>"
						placeholder="Например: SIG-7F3A9C21 (необязательно, если загружен PDF)">
					<button type="submit" class="verify-btn">Проверить</button>
				</div>
			</div>

			<div class="verify-field verify-field--file">
				<label for="verify-pdf-input">Проверить целостность PDF-файла (необязательно)</label>
				<input type="file" id="verify-pdf-input" name="verify_pdf" accept=".pdf,application/pdf">
				<small>Файл не сохраняется на сервере — система только пересчитает его контрольный хеш SHA-256 и сверит с эталоном.</small>
			</div>
		</form>

		<!-- БЛОК РЕЗУЛЬТАТА ПРОВЕРКИ -->
		<?php if ($submitted): ?>

			<?php if (!$op_valid || !$record): ?>
				<div class="verify-card verify-result verify-result--error">
					<div class="verify-status-icon">✕</div>

					<?php if ($file_error !== ''): ?>
						<h2>Ошибка проверки файла</h2>
						<p><?php echo esc_html($file_error); ?></p>
					<?php elseif ($file_check_done && $op_id === ''): ?>
						<h2>Документ не найден в реестре</h2>
						<p>
							Загруженный PDF-файл отсутствует в реестре подписанных документов или был изменён после подписания.
						</p>
						<?php if ($uploaded_hash !== ''): ?>
							<div style="margin-top: 12px; font-size: 12px;">
								SHA-256 загруженного файла: <code class="verify-hash"><?php echo esc_html($uploaded_hash); ?></code>
							</div>
						<?php endif; ?>
					<?php else: ?>
						<h2>Операция не найдена</h2>
						<p>
							Запись с идентификатором <strong><?php echo esc_html($op_id); ?></strong> отсутствует в реестре подписанных документов.
							Проверьте правильность ввода кода с листа подписания.
						</p>
					<?php endif; ?>
				</div>

			<?php else: ?>
				<div class="verify-card verify-result verify-result--ok">
					<div class="verify-status-head">
						<div class="verify-status-icon">✓</div>
						<div>
							<h2>Подпись действительна</h2>
							<p>Документ подписан простой электронной подписью в соответствии с ч. 2 ст. 6 Федерального закона № 63-ФЗ.</p>
						</div>
					</div>

					<!-- Результат сверки загруженного PDF (если файл прикрепляли) -->
					<?php if ($file_error !== ''): ?>
						<div class="verify-file-banner verify-file-banner--warn">
							<strong>Ошибка проверки файла:</strong> <?php echo esc_html($file_error); ?>
						</div>
					<?php elseif ($file_check_done): ?>
						<?php if ($file_is_valid): ?>
							<div class="verify-file-banner verify-file-banner--ok">
								<strong>✓ Целостность PDF-файла подтверждена:</strong> контрольная сумма SHA-256 загруженного документа полностью совпадает с оригиналом. Файл не изменялся после подписания.
							</div>
						<?php else: ?>
							<div class="verify-file-banner verify-file-banner--danger">
								<strong>✕ Внимание! Файл был изменён:</strong> контрольная сумма SHA-256 загруженного PDF не совпадает с документом, подписанным в операции <?php echo esc_html($record['operation_id']); ?>.
								<?php if ($uploaded_hash !== ''): ?>
									<div style="margin-top: 8px; font-size: 12px;">
										SHA-256 загруженного файла: <code class="verify-hash"><?php echo esc_html($uploaded_hash); ?></code>
									</div>
								<?php endif; ?>
							</div>
						<?php endif; ?>

					<?php endif; ?>

					<!-- Сведения из протокола подписания -->
					<dl class="verify-details">
						<div class="verify-row">
							<dt>ID операции</dt>
							<dd><code><?php echo esc_html($record['operation_id']); ?></code></dd>
						</div>
						<div class="verify-row">
							<dt>Документ</dt>
							<dd><strong><?php echo esc_html($record['doc_title'] ?? 'Договор оказания услуг'); ?></strong></dd>
						</div>
						<div class="verify-row">
							<dt>Дата и время подписания</dt>
							<dd><?php echo esc_html($record['signed_at'] ?? '—'); ?></dd>
						</div>
						<div class="verify-row">
							<dt>Подписант (Заказчик)</dt>
							<dd><?php echo esc_html($record['client_name'] ?? '—'); ?></dd>
						</div>
						<div class="verify-row">
							<dt>Канал идентификации</dt>
							<dd>Одноразовый SMS-код на номер <strong><?php echo esc_html($record['phone_masked'] ?? '—'); ?></strong></dd>
						</div>
						<div class="verify-row">
							<dt>SHA-256 исходного файла</dt>
							<dd><code class="verify-hash"><?php echo esc_html($record['source_pdf_hash'] ?? '—'); ?></code></dd>
						</div>
						<?php if (!empty($record['signed_pdf_hash'])): ?>
							<div class="verify-row">
								<dt>SHA-256 подписанного PDF</dt>
								<dd><code class="verify-hash"><?php echo esc_html($record['signed_pdf_hash']); ?></code></dd>
							</div>
						<?php endif; ?>
					</dl>
				</div>
			<?php endif; ?>

		<?php endif; ?>

	</div>
</main>

<style>
	.verify-page {
		padding: 60px 20px 90px;
		background: #f5f7fa;
		min-height: 75vh;
		height: 100vh;
		position: relative;
		z-index: 999999;
		color: #172943;
	}

	.verify-container {
		max-width: 760px;
		margin: 0 auto;
	}

	.verify-header {
		text-align: center;
		margin-bottom: 32px;
	}

	.verify-badge {
		display: inline-block;
		font-size: 12px;
		font-weight: 600;
		letter-spacing: 0.04em;
		text-transform: uppercase;
		color: #2e456e;
		background: #e6ecf5;
		padding: 6px 14px;
		border-radius: 999px;
		margin-bottom: 14px;
	}

	.verify-header h1 {
		margin: 0 0 12px;
		font-size: clamp(24px, 3.5vw, 34px);
		color: #142541;
		line-height: 1.2;
	}

	.verify-header p {
		margin: 0 auto;
		max-width: 580px;
		font-size: 15px;
		line-height: 1.6;
		color: #5a687c;
	}

	.verify-card {
		background: #ffffff;
		border: 1px solid #dce1e8;
		border-radius: 10px;
		padding: 28px 32px;
		margin-bottom: 24px;
		box-shadow: 0 10px 30px rgba(20, 37, 65, 0.04);
	}

	.verify-field {
		margin-bottom: 20px;
	}

	.verify-field:last-child {
		margin-bottom: 0;
	}

	.verify-field label {
		display: block;
		font-size: 13px;
		font-weight: 600;
		color: #142541;
		margin-bottom: 8px;
	}

	.verify-input-row {
		display: flex;
		gap: 12px;
	}

	.verify-input-row input[type="text"] {
		flex: 1;
		height: 46px;
		padding: 0 14px;
		border: 1px solid #cbd5e1;
		border-radius: 6px;
		font-size: 15px;
		font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
		text-transform: uppercase;
		outline: none;
	}

	.verify-input-row input[type="text"]:focus {
		border-color: #2e456e;
	}

	.verify-btn {
		height: 46px;
		padding: 0 24px;
		background: #2e456e;
		color: #ffffff;
		border: none;
		border-radius: 6px;
		font-size: 14px;
		font-weight: 600;
		cursor: pointer;
		transition: background 0.2s;
	}

	.verify-btn:hover {
		background: #1d355d;
	}

	.verify-field--file {
		padding-top: 18px;
		border-top: 1px dashed #dce1e8;
	}

	.verify-field--file input[type="file"] {
		display: block;
		width: 100%;
		font-size: 14px;
		margin-bottom: 6px;
	}

	.verify-field--file small {
		display: block;
		font-size: 12px;
		color: #637084;
		line-height: 1.45;
	}

	.verify-status-head {
		display: flex;
		align-items: flex-start;
		gap: 16px;
		margin-bottom: 22px;
	}

	.verify-status-icon {
		width: 44px;
		height: 44px;
		border-radius: 50%;
		display: grid;
		place-items: center;
		font-size: 20px;
		font-weight: 700;
		flex-shrink: 0;
	}

	.verify-result--ok .verify-status-icon {
		background: #e7f6ed;
		color: #157347;
		border: 1px solid #bfe5ce;
	}

	.verify-result--error {
		text-align: center;
	}

	.verify-result--error .verify-status-icon {
		margin: 0 auto 14px;
		background: #fdf0f0;
		color: #b42318;
		border: 1px solid #f3c2c2;
	}

	.verify-result h2 {
		margin: 0 0 6px;
		font-size: 20px;
		color: #142541;
	}

	.verify-result p {
		margin: 0;
		font-size: 14px;
		color: #5a687c;
		line-height: 1.55;
	}

	.verify-file-banner {
		padding: 14px 16px;
		border-radius: 6px;
		font-size: 13.5px;
		line-height: 1.5;
		margin-bottom: 22px;
	}

	.verify-file-banner--ok {
		background: #e7f6ed;
		border: 1px solid #bfe5ce;
		color: #157347;
	}

	.verify-file-banner--danger {
		background: #fdf0f0;
		border: 1px solid #f3c2c2;
		color: #b42318;
	}

	.verify-file-banner--warn {
		background: #fff7e6;
		border: 1px solid #f5dca6;
		color: #9a5b00;
	}

	.verify-details {
		margin: 0;
		border-top: 1px solid #eef1f5;
	}

	.verify-row {
		display: grid;
		grid-template-columns: 220px 1fr;
		gap: 16px;
		padding: 13px 0;
		border-bottom: 1px solid #eef1f5;
		font-size: 14px;
		line-height: 1.5;
	}

	.verify-row:last-child {
		border-bottom: none;
		padding-bottom: 0;
	}

	.verify-row dt {
		color: #637084;
	}

	.verify-row dd {
		margin: 0;
		color: #172943;
		word-break: break-word;
	}

	.verify-hash {
		display: inline-block;
		font-size: 12px;
		background: #f5f7fa;
		padding: 4px 8px;
		border-radius: 4px;
		border: 1px solid #e2e8f0;
		word-break: break-all;
	}

	@media (max-width: 640px) {
		.verify-card {
			padding: 22px 18px;
		}

		.verify-input-row {
			flex-direction: column;
		}

		.verify-btn {
			width: 100%;
		}

		.verify-row {
			grid-template-columns: 1fr;
			gap: 4px;
		}
	}
</style>

<?php
get_footer();
