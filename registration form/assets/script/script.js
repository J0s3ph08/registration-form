function validateForm() {
      let first = document.querySelector(".iptname[placeholder='Enter first name']").value.trim();
      let middle = document.querySelector(".iptname[placeholder='Enter middle name']").value.trim();
      let last = document.querySelector(".iptname[placeholder='Enter last name']").value.trim();

      let yearCheckboxes = document.querySelectorAll("input[type='checkbox']");
      let checkedYears = Array.from(yearCheckboxes).filter(cb => cb.checked);

      let section = document.querySelector(".ddsec").value;
      let diploma = document.querySelector(".diploma").value;

      let idInputs = document.querySelectorAll(".IDno + span input, .IDno + span + span input, .IDno + span + span + span input");
      let idValid = Array.from(idInputs).every(input => input.value.trim() !== "");

      // Validation
      if (first === "" || middle === "" || last === "") {
        alert("Please fill out all name fields.");
        return false;
      }

      if (checkedYears.length !== 1) {
        alert("Please select exactly one year.");
        return false;
      }

      if (section === "") {
        alert("Please select a section.");
        return false;
      }

      if (!idValid) {
        alert("Please complete the ID number fields.");
        return false;
      }

      if (diploma === "") {
        alert("Please select a diploma program.");
        return false;
      }

      alert("Registration Successful!");
      return true;
    }