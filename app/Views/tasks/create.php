<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4 mb-0">
                    Новая задача
                </h1>
            </div>

            <div class="card-body">
                <form action="/tasks" method="post">
                    <?= csrfFiled() ?>
                    <div class="mb-3">
                        
                        <label for="title" class="form-label">Назавние</label>
                        <input
                            id="title"
                            type="text"
                            name="title"
                            value="<?= old("title") ?>"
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
                            <?= old("description") ?>
                        </textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Статус</label>
                        <select
                            id="status"
                            name="status"
                            class="form-select 
                            <?= isset($errors["status"]) 
                                ? "is-invalid" 
                                : "" ?>">
                            <option 
                                value="new"
                                <?= old("status", "new") === "new" 
                                    ? "selected"
                                    : "" ?>>
                                Новая
                            </option>
                            <option 
                                value="in_progress"
                                <?= old("status") === "in_progress" 
                                    ? "selected"
                                    : "" ?>>
                                В процессе
                            </option>
                            <option 
                                value="completed"
                                <?= old("status") === "completed" 
                                    ? "selected"
                                    : "" ?>>
                                Завершена
                            </option>
                        </select>
                        
                        <?php if (isset($errors["status"])): ?>
                            <div class="invalid-feedback">
                                <?= escape($errors["status"]) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Сохранить
                        </button>
                        <a href="/tasks" class="btn btn-outline-secondary">
                            Отмена
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>