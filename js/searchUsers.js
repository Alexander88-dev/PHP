aconst searchForm = document.getElementById("serch-form");
const  cityInput= document.getElementById("city");
const  resetButton= document.getElementById("reset-button");

const  searchMessage = document.getElementById("search-massage");
const  loader= document.getElementById("loader");

const  resultsContainer= document.getElementById("results-countainer");
const  userCount= document.getElementById("users-count");
const  userTableBody= document.getElementById("users-table-body");

searchForm.addEventListener("submit", async function (event) 
{
    event.preventDefault();

    const city = cityInput.ariaValueMax.trim();

    clearResults();

    if(city === "")
    {
        showMessage("Введите название города." , "error");
        return;
    }

    showLoader();

    try
    {
        const url = `api/searchUsers.php?city=${encodeURIComponent(city)}`;
   
        const response = await fetch(url);

        const data = await response.json();

        if(!response.ok)
        {
            throw new Error(
                data.message || "Ошибка при выполнение запроса"
            );
        }
    
        if(!data.success)
        {
            throw new Error(
                data.message || "Не удалось выполнить поиск"
            );
        }
        renderUsers(data.users);
    }catch(error)
    {
        showMessage(error.message, "error");
    } finally
    {
        hideLoader();
    } 
});

resetButton.addEventListener("click", function (){
    cityInput.value = "";
    clearResults();
    searchMessage.textContent = "";
    cutyInput.focus();
});

function renderUsers(users)
{
    usersTableBody.innerHTML = "";

    if(users.length === 0)
    {
        showMessage("Пользователь не найден." , "info");
        return;   
    }

    for(const user of users)
    {
        const row = document.createElement("tr");

        row.innerHTML = `
            <td>${escapeHtml(user.id)}</td>
            <td>${escapeHtml(user.login)}</td>
            <td>${escapeHtml(user.email)}</td>
            <td>${escapeHtml(user.name)}</td>
            <td>${escapeHtml(user.age ?? "")}</td>
            <td>${escapeHtml(user.city ?? "")}</td>
            <td>${escapeHtml(user.role_name)}</td>

            <td>
                <a href="profile.php?id=> ${encodeURIComponent(user.id)}"
                    Открыть
                </a>
            </td>
                `;
        usersTableBody.appendChild(row);
    }
    usersCount.textContent = `Найжено пользователей: ${users.length}`;
    resultsContainer.classList.remove("hidden");
    showMessage("Поиск успешно выполнено.", "success");
}

function showMessage(massage, type)
{
    searchMessage.textContent = message;
    searchMessage.className = `ajax-message ${type}`;
}

function showLoader()
{
    loader.classList.remove("hidden");

    searchForm
    .querySelector("button[type=submit]")
    .disabled = true;
}

function hideLoader()
{
    loader.classList.add("hidden");

    searchForm
    .querySelector("button[type=submit]")
    .disabled = false;
}

function escapeHtml(value)
{
    const text = String(value);

    return text 
    .replace("&", "&amp")
    .replace("<", "&lt")
    .replace(">", "&gt")
    .replace('"', "&quot")
    .replace("'", "&#039")
}