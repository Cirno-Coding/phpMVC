<?php 

$titleValue = old(
    "title",
    $task["title"]
);

$descriptionValue = old(
    "description",
    $task["description"] ?? ""
);

$statusValue = old(
    "status",
    $task["status"]
);

?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4 mb-0">
                    Редактирование задачи
                </h1>
            </div>

            <div class="card-body">
                <form action="/tasks/<?= escape($task["id"]) ?>/update" method="post">
                    <?= csrfFiled() ?>

                    <div class="mb-3">
                        <label for="title" class="form-label">Название</label>
                        <input
                            id="title"
                            type="text"
                            name="title"
                            value="<?= $titleValue ?>"
                            class="form-control  
                            <?= isset($errors["title"]) 
                                ? "is-invalid"
                                : ""  ?>">
                        
                        <?php if (isset($errors["title"])): ?>
                            <div class="invalid-feedback">
                                <?= escape($errors["title"]) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Описание</label>
                        <textarea
                            id="description"
                            rows="5"
                            name="description"
                            class="form-control">
                            <?= $descriptionValue ?>
                        </textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Статус</label>
                        <select
                            id="status"
                            name="status"
                            class="form-select">
                            <option 
                                value="new"
                                <?= $statusValue === "new" 
                                    ? "selected"
                                    : "" ?>>
                                Новая
                            </option>
                            <option 
                                value="in_progress"
                                <?= $statusValue === "in_progress" 
                                    ? "selected"
                                    : "" ?>>
                                В процессе
                            </option>
                            <option 
                                value="completed"
                                <?= $statusValue === "completed" 
                                    ? "selected"
                                    : "" ?>>
                                Завершена
                            </option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Сохранить изменения
                        </button>
                        <a
                            href="/tasks/<?= escape($task["id"]) ?>"
                            class="btn btn-outline-secondary"
                        >
                            Отмена
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>